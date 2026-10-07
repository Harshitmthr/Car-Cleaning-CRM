<?php

namespace app\Models;

use app\Core\Model;

class Payment extends Model
{
    public $id;
    public $customer_id;
    public $amount;
    public $payment_method;
    public $gateway;
    public $gateway_txn_id;
    public $internal_txn_id;
    public $status;
    public $gateway_response;
    public $date;
    public $collected_by;
    public $created_at;
    public $deleted_at;

    public static function tableName(): string
    {
        return 'payments';
    }

    public function attributes(): array
    {
        return [
            'customer_id', 'amount', 'payment_method', 'gateway',
            'gateway_txn_id', 'internal_txn_id', 'status',
            'gateway_response', 'date', 'collected_by'
        ];
    }
}
