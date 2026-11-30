<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table         = 'orders';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'order_number', 'user_id', 'coupon_id', 'coupon_code',
        'recipient_name', 'recipient_phone', 'recipient_email',
        'province', 'city', 'district', 'subdistrict', 'postal_code',
        'full_address', 'order_notes', 'subtotal', 'product_discount_total',
        'coupon_discount', 'shipping_cost', 'shipping_service', 'cod_fee', 'grand_total',
        'payment_method', 'payment_status', 'order_status', 'payment_deadline',
        'cancel_reason', 'cancelled_by', 'cancelled_at', 'completed_at',
    ];

    public function getFullOrder(int $orderId): ?array
    {
        $order = $this->select('orders.*, users.full_name as customer_name, users.email as customer_email')
            ->join('users', 'users.id = orders.user_id', 'left')
            ->where('orders.id', $orderId)
            ->first();

        if (! $order) {
            return null;
        }

        $order['items'] = $this->db->table('order_items')
            ->where('order_id', $orderId)
            ->get()
            ->getResultArray();

        $order['payment'] = $this->db->table('payments')
            ->where('order_id', $orderId)
            ->orderBy('id', 'DESC')
            ->get()
            ->getRowArray();

        $order['shipment'] = $this->db->table('shipments')
            ->where('order_id', $orderId)
            ->orderBy('id', 'DESC')
            ->get()
            ->getRowArray();

        $order['histories'] = $this->db->table('order_status_histories osh')
            ->select('osh.*, u.full_name as actor_name')
            ->join('users u', 'u.id = osh.changed_by', 'left')
            ->where('osh.order_id', $orderId)
            ->orderBy('osh.id', 'ASC')
            ->get()
            ->getResultArray();

        return $order;
    }

    public function getFullOrderByNumber(string $orderNumber): ?array
    {
        $row = $this->where('order_number', trim($orderNumber))->first();
        if (! $row) {
            return null;
        }
        return $this->getFullOrder((int) $row['id']);
    }
}
