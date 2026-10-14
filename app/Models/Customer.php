<?php

namespace app\Models;

use app\Core\Model;

class Customer extends Model
{
    public $id;
    public $customer_code;
    public $name;
    public $mobile;
    public $whatsapp;
    public $email;
    public $password;
    public $address;
    public $landmark;
    public $area_id;
    public $lat;
    public $lng;
    public $notes;
    public $join_date;
    public $status;
    public $deleted_at;
    public $created_at;

    public static function tableName(): string
    {
        return 'customers';
    }

    public function attributes(): array
    {
        return [
            'customer_code', 'name', 'mobile', 'whatsapp', 'email',
            'password', 'address', 'landmark', 'area_id', 'lat',
            'lng', 'notes', 'join_date', 'status', 'deleted_at'
        ];
    }
}
