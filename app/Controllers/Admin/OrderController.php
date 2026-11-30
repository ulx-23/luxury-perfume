<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Services\InventoryService;
use App\Services\OrderService;

class OrderController extends BaseController
{
    private OrderModel $orders;
    private OrderService $orderService;

    public function __construct()
    {
        $this->orders       = new OrderModel();
        $this->orderService = new OrderService();
    }

    public function index()
    {
        (new InventoryService())->releaseExpiredReservations();

        $filters = [
            'q'              => trim((string) $this->request->getGet('q')),
            'order_status'   => trim((string) $this->request->getGet('order_status')),
            'payment_method' => trim((string) $this->request->getGet('payment_method')),
            'payment_status' => trim((string) $this->request->getGet('payment_status')),
            'start_date'     => trim((string) $this->request->getGet('start_date')),
            'end_date'       => trim((string) $this->request->getGet('end_date')),
        ];

        $builder = $this->orders->select('orders.*, users.full_name as customer_name')
            ->join('users', 'users.id = orders.user_id', 'left');

        if ($filters['q'] !== '') {
            $builder->groupStart()
                ->like('orders.order_number', $filters['q'])
                ->orLike('orders.recipient_name', $filters['q'])
                ->orLike('orders.recipient_phone', $filters['q'])
                ->orLike('users.full_name', $filters['q'])
                ->groupEnd();
        }
        if ($filters['order_status'] !== '') {
            $builder->where('orders.order_status', $filters['order_status']);
        }
        if ($filters['payment_method'] !== '') {
            $builder->where('orders.payment_method', $filters['payment_method']);
        }
        if ($filters['payment_status'] !== '') {
            $builder->where('orders.payment_status', $filters['payment_status']);
        }
        if ($filters['start_date'] !== '') {
            $builder->where('orders.created_at >=', $filters['start_date'] . ' 00:00:00');
        }
        if ($filters['end_date'] !== '') {
            $builder->where('orders.created_at <=', $filters['end_date'] . ' 23:59:59');
        }

        $list = $builder->orderBy('orders.id', 'DESC')->paginate(15, 'admin_orders');

        return view('admin/orders/index', [
            'pageTitle' => 'Manajemen Pesanan & Pengiriman',
            'adminNav'  => 'orders',
            'orders'    => $list,
            'pager'     => $this->orders->pager,
            'filters'   => $filters,
        ]);
    }

    public function show(int $id)
    {
        (new InventoryService())->releaseExpiredReservations();

        $order = $this->orders->getFullOrder($id);
        if (! $order) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $webhooks = db_connect()->table('payment_notifications')
            ->where('order_id', $id)
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();

        return view('admin/orders/show', [
            'pageTitle' => 'Detail Pesanan ' . $order['order_number'],
            'adminNav'  => 'orders',
            'order'     => $order,
            'webhooks'  => $webhooks,
        ]);
    }

    public function updateStatus(int $id)
    {
        $stage = trim((string) $this->request->getPost('order_status'));
        $extra = [
            'courier_name'    => $this->request->getPost('courier_name'),
            'tracking_number' => $this->request->getPost('tracking_number'),
            'received_by'     => $this->request->getPost('received_by'),
            'notes'           => $this->request->getPost('notes'),
        ];

        $res = $this->orderService->updateOrderStage($id, $stage, $extra);
        return redirect()->to(base_url('admin/orders/' . $id))->with($res['success'] ? 'success' : 'error', $res['message']);
    }

    public function confirmCodPayment(int $id)
    {
        $notes = trim((string) $this->request->getPost('cod_notes'));
        $res   = $this->orderService->confirmCodPaymentCollection($id, $notes);
        return redirect()->to(base_url('admin/orders/' . $id))->with($res['success'] ? 'success' : 'error', $res['message']);
    }

    public function cancel(int $id)
    {
        $reason = trim((string) $this->request->getPost('cancel_reason'));
        $res    = $this->orderService->cancelOrder($id, $reason, false);
        return redirect()->to(base_url('admin/orders/' . $id))->with($res['success'] ? 'success' : 'error', $res['message']);
    }
}
