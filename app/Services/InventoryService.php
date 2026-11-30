<?php

namespace App\Services;

use App\Models\InventoryMovementModel;
use App\Models\InventoryReservationModel;
use App\Models\OrderStatusHistoryModel;
use App\Models\ProductModel;

class InventoryService
{
    private \CodeIgniter\Database\BaseConnection $db;
    private ProductModel $products;

    public function __construct()
    {
        $this->db       = db_connect();
        $this->products = new ProductModel();
    }

    /**
     * Automatically releases expired stock reservations for unpaid pending Midtrans orders (PRD 3.7).
     */
    public function releaseExpiredReservations(): int
    {
        $now = date('Y-m-d H:i:s');

        $expiredOrderIds = $this->db->table('inventory_reservations')
            ->select('DISTINCT(order_id) as order_id', false)
            ->where('status', 'active')
            ->where('expires_at <', $now)
            ->get()
            ->getResultArray();

        $releasedCount = 0;

        foreach ($expiredOrderIds as $row) {
            $orderId = (int) $row['order_id'];
            $order   = $this->db->table('orders')->where('id', $orderId)->get()->getRowArray();
            if (! $order) {
                continue;
            }

            // Only auto-expire orders that are still unpaid/pending
            if (! in_array($order['payment_status'], ['unpaid', 'pending'], true)) {
                continue;
            }
            if (in_array($order['order_status'], ['cancelled', 'completed'], true)) {
                continue;
            }

            $this->db->transStart();

            $this->releaseOrderStockInternal($orderId, 'expired', 'Pelepasan stok otomatis karena batas waktu pembayaran berakhir.');

            $this->db->table('orders')->where('id', $orderId)->update([
                'payment_status' => 'expired',
                'order_status'   => 'cancelled',
                'cancel_reason'  => 'Batas waktu pembayaran berakhir otomatis.',
                'cancelled_at'   => $now,
                'updated_at'     => $now,
            ]);

            $this->db->table('payments')->where('order_id', $orderId)->whereIn('status', ['unpaid', 'pending'])->update([
                'status'     => 'expired',
                'updated_at' => $now,
            ]);

            (new OrderStatusHistoryModel())->insert([
                'order_id'       => $orderId,
                'status'         => 'cancelled',
                'payment_status' => 'expired',
                'title'          => 'Pesanan Kedaluwarsa Otomatis',
                'notes'          => 'Pembayaran melewati batas waktu. Stok reservasi telah dikembalikan ke gudang.',
                'actor_role'     => 'system',
                'created_at'     => $now,
            ]);

            $this->db->transComplete();

            if ($this->db->transStatus()) {
                $releasedCount++;
                AuditService::notifyUser(
                    (int) $order['user_id'],
                    'order',
                    'Pesanan ' . $order['order_number'] . ' Kedaluwarsa',
                    'Batas waktu pembayaran untuk pesanan ' . $order['order_number'] . ' telah berakhir dan pesanan dibatalkan otomatis.',
                    '/account/orders/' . $order['order_number']
                );
            }
        }

        return $releasedCount;
    }

    /**
     * Reserve stock inside an active transaction during checkout.
     * Prevents negative stock and double deduction using row-level FOR UPDATE lock.
     */
    public function reserveForOrderItem(
        int $orderId,
        string $orderNumber,
        int $productId,
        ?int $variantId,
        int $qty,
        string $expiresAt,
        ?int $userId = null
    ): void {
        $now = date('Y-m-d H:i:s');

        if ($variantId) {
            $variant = $this->db->query(
                'SELECT * FROM product_variants WHERE id = ? FOR UPDATE',
                [$variantId]
            )->getRowArray();

            if (! $variant || (int) $variant['is_active'] !== 1) {
                throw new \RuntimeException('Variasi produk tidak ditemukan atau sudah tidak aktif.');
            }

            $stockBefore = (int) $variant['stock'];
            if ($stockBefore < $qty) {
                throw new \RuntimeException('Stok variasi "' . $variant['variant_name'] . '" tidak mencukupi (tersisa ' . $stockBefore . ').');
            }

            $stockAfter = $stockBefore - $qty;
            $reserved   = (int) $variant['reserved_stock'] + $qty;

            $this->db->table('product_variants')->where('id', $variantId)->update([
                'stock'          => $stockAfter,
                'reserved_stock' => $reserved,
                'updated_at'     => $now,
            ]);

            $this->products->syncAggregateStock($productId);
        } else {
            $prod = $this->db->query(
                'SELECT * FROM products WHERE id = ? FOR UPDATE',
                [$productId]
            )->getRowArray();

            if (! $prod || (int) $prod['is_active'] !== 1) {
                throw new \RuntimeException('Produk tidak ditemukan atau tidak aktif.');
            }

            $stockBefore = (int) $prod['stock'];
            if ($stockBefore < $qty) {
                throw new \RuntimeException('Stok produk "' . $prod['name'] . '" tidak mencukupi (tersisa ' . $stockBefore . ').');
            }

            $stockAfter = $stockBefore - $qty;
            $this->db->table('products')->where('id', $productId)->update([
                'stock'      => $stockAfter,
                'updated_at' => $now,
            ]);
        }

        (new InventoryMovementModel())->insert([
            'product_id'         => $productId,
            'product_variant_id' => $variantId,
            'order_id'           => $orderId,
            'movement_type'      => 'reserve',
            'quantity'           => -$qty,
            'stock_before'       => $stockBefore,
            'stock_after'        => $stockAfter,
            'reference_code'     => $orderNumber,
            'notes'              => 'Reservasi stok pesanan ' . $orderNumber,
            'created_by'         => $userId,
            'created_at'         => $now,
        ]);

        (new InventoryReservationModel())->insert([
            'order_id'           => $orderId,
            'product_id'         => $productId,
            'product_variant_id' => $variantId,
            'quantity'           => $qty,
            'status'             => 'active',
            'expires_at'         => $expiresAt,
        ]);
    }

    /**
     * Commits an active reservation when payment is confirmed (Midtrans settlement or COD confirmation).
     * Never deducts stock a second time!
     */
    public function commitOrderReservation(int $orderId): void
    {
        $now          = date('Y-m-d H:i:s');
        $reservations = $this->db->table('inventory_reservations')
            ->where('order_id', $orderId)
            ->where('status', 'active')
            ->get()
            ->getResultArray();

        foreach ($reservations as $res) {
            $qty       = (int) $res['quantity'];
            $productId = (int) $res['product_id'];
            $variantId = $res['product_variant_id'] ? (int) $res['product_variant_id'] : null;

            if ($variantId) {
                $v = $this->db->query('SELECT reserved_stock FROM product_variants WHERE id = ? FOR UPDATE', [$variantId])->getRowArray();
                if ($v) {
                    $newReserved = max(0, (int) $v['reserved_stock'] - $qty);
                    $this->db->table('product_variants')->where('id', $variantId)->update([
                        'reserved_stock' => $newReserved,
                        'updated_at'     => $now,
                    ]);
                }
            }

            // Increment sold_count once upon commitment
            $this->db->query('UPDATE products SET sold_count = sold_count + ? WHERE id = ?', [$qty, $productId]);

            $this->db->table('inventory_reservations')->where('id', (int) $res['id'])->update([
                'status'       => 'committed',
                'committed_at' => $now,
                'updated_at'   => $now,
            ]);
        }
    }

    /**
     * Restores stock idempotently when an order is cancelled/expired/refunded (FR-030).
     */
    public function releaseOrderStockInternal(int $orderId, string $targetResStatus = 'released', string $reason = 'Pembatalan pesanan'): void
    {
        $now          = date('Y-m-d H:i:s');
        $order        = $this->db->table('orders')->where('id', $orderId)->get()->getRowArray();
        $orderNumber  = $order['order_number'] ?? ('ORDER-' . $orderId);

        $reservations = $this->db->table('inventory_reservations')
            ->where('order_id', $orderId)
            ->whereIn('status', ['active', 'committed'])
            ->get()
            ->getResultArray();

        foreach ($reservations as $res) {
            $qty       = (int) $res['quantity'];
            $productId = (int) $res['product_id'];
            $variantId = $res['product_variant_id'] ? (int) $res['product_variant_id'] : null;
            $wasCommitted = ($res['status'] === 'committed');

            if ($variantId) {
                $v = $this->db->query('SELECT stock, reserved_stock FROM product_variants WHERE id = ? FOR UPDATE', [$variantId])->getRowArray();
                if ($v) {
                    $stockBefore = (int) $v['stock'];
                    $stockAfter  = $stockBefore + $qty;
                    $newReserved = $wasCommitted ? (int) $v['reserved_stock'] : max(0, (int) $v['reserved_stock'] - $qty);

                    $this->db->table('product_variants')->where('id', $variantId)->update([
                        'stock'          => $stockAfter,
                        'reserved_stock' => $newReserved,
                        'updated_at'     => $now,
                    ]);
                    $this->products->syncAggregateStock($productId);
                } else {
                    continue;
                }
            } else {
                $p = $this->db->query('SELECT stock FROM products WHERE id = ? FOR UPDATE', [$productId])->getRowArray();
                if (! $p) {
                    continue;
                }
                $stockBefore = (int) $p['stock'];
                $stockAfter  = $stockBefore + $qty;
                $this->db->table('products')->where('id', $productId)->update([
                    'stock'      => $stockAfter,
                    'updated_at' => $now,
                ]);
            }

            if ($wasCommitted) {
                $this->db->query('UPDATE products SET sold_count = GREATEST(0, sold_count - ?) WHERE id = ?', [$qty, $productId]);
            }

            (new InventoryMovementModel())->insert([
                'product_id'         => $productId,
                'product_variant_id' => $variantId,
                'order_id'           => $orderId,
                'movement_type'      => $targetResStatus === 'expired' ? 'release' : 'return',
                'quantity'           => $qty,
                'stock_before'       => $stockBefore,
                'stock_after'        => $stockAfter,
                'reference_code'     => $orderNumber,
                'notes'              => $reason,
                'created_by'         => current_user()['id'] ?? null,
                'created_at'         => $now,
            ]);

            $this->db->table('inventory_reservations')->where('id', (int) $res['id'])->update([
                'status'      => $targetResStatus,
                'released_at' => $now,
                'updated_at'  => $now,
            ]);
        }
    }

    /**
     * Manual inventory movement from Admin Warehouse Module (in, out, adjustment).
     */
    public function adjustVariantStock(
        int $variantId,
        string $movementType,
        int $quantity,
        string $notes = '',
        ?string $referenceCode = null
    ): array {
        if ($quantity <= 0 && $movementType !== 'adjustment') {
            return ['success' => false, 'message' => 'Jumlah stok harus lebih dari 0.'];
        }
        if ($movementType === 'adjustment' && $quantity < 0) {
            return ['success' => false, 'message' => 'Stok hasil penyesuaian tidak boleh bernilai negatif.'];
        }

        $now = date('Y-m-d H:i:s');
        $this->db->transStart();

        $variant = $this->db->query('SELECT * FROM product_variants WHERE id = ? FOR UPDATE', [$variantId])->getRowArray();
        if (! $variant) {
            $this->db->transRollback();
            return ['success' => false, 'message' => 'Variasi produk tidak ditemukan.'];
        }

        $stockBefore = (int) $variant['stock'];
        if ($movementType === 'in') {
            $stockAfter = $stockBefore + $quantity;
            $delta      = $quantity;
        } elseif ($movementType === 'out') {
            if ($stockBefore < $quantity) {
                $this->db->transRollback();
                return ['success' => false, 'message' => 'Stok keluar melebihi stok tersedia (' . $stockBefore . '). Sistem mencegah stok negatif.'];
            }
            $stockAfter = $stockBefore - $quantity;
            $delta      = -$quantity;
        } elseif ($movementType === 'adjustment') {
            $stockAfter = $quantity;
            $delta      = $stockAfter - $stockBefore;
        } else {
            $this->db->transRollback();
            return ['success' => false, 'message' => 'Tipe mutasi stok tidak valid.'];
        }

        $this->db->table('product_variants')->where('id', $variantId)->update([
            'stock'      => $stockAfter,
            'updated_at' => $now,
        ]);

        $productId = (int) $variant['product_id'];
        $this->products->syncAggregateStock($productId);

        (new InventoryMovementModel())->insert([
            'product_id'         => $productId,
            'product_variant_id' => $variantId,
            'movement_type'      => $movementType,
            'quantity'           => $delta,
            'stock_before'       => $stockBefore,
            'stock_after'        => $stockAfter,
            'reference_code'     => $referenceCode ?: ('ADJ-' . date('YmdHis')),
            'notes'              => $notes ?: ('Mutasi stok (' . $movementType . ')'),
            'created_by'         => current_user()['id'] ?? null,
            'created_at'         => $now,
        ]);

        $this->db->transComplete();

        if (! $this->db->transStatus()) {
            return ['success' => false, 'message' => 'Gagal menyimpan perubahan stok.'];
        }

        AuditService::log(
            'stock_' . $movementType,
            'inventory',
            "Mutasi stok varian #{$variantId} ({$variant['sku']}): {$stockBefore} -> {$stockAfter}",
            'product_variant',
            $variantId,
            ['stock' => $stockBefore],
            ['stock' => $stockAfter]
        );

        return ['success' => true, 'stock_before' => $stockBefore, 'stock_after' => $stockAfter];
    }
}
