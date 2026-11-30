<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentNotificationModel extends Model
{
    protected $table         = 'payment_notifications';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'order_id', 'payment_id', 'idempotency_key', 'midtrans_order_id',
        'transaction_id', 'transaction_status', 'payment_type', 'status_code',
        'gross_amount', 'signature_key', 'is_signature_valid', 'is_processed',
        'payload', 'ip_address', 'processed_at', 'created_at',
    ];
}
