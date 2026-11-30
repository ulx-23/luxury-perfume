<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table         = 'payments';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'order_id', 'payment_method', 'gateway', 'snap_token', 'snap_redirect_url',
        'midtrans_order_id', 'transaction_id', 'payment_type', 'va_number', 'bank',
        'gross_amount', 'status', 'fraud_status', 'paid_at', 'expired_at',
        'cod_collected_by', 'cod_collected_at', 'cod_notes', 'raw_response',
    ];
}
