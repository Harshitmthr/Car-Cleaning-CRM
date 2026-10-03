<?php

namespace app\Models;

use app\Core\Model;

class Vehicle extends Model
{
    public $id;
    public $customer_id;
    public $type;
    public $brand;
    public $model;
    public $registration_number;
    public $color;
    public $parking_location;
    public $photo;
    public $created_at;

    public static function tableName(): string
    {
        return 'vehicles';
    }

    public function attributes(): array
    {
        return [
            'customer_id', 'type', 'brand', 'model',
            'registration_number', 'color', 'parking_location', 'photo'
        ];
    }
}
