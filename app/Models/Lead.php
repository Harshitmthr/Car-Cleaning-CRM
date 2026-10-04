<?php

namespace app\Models;

use app\Core\Model;

class Lead extends Model
{
    public $id;
    public $name;
    public $mobile;
    public $email;
    public $address;
    public $area_id;
    public $vehicle_brand;
    public $vehicle_model;
    public $vehicle_year;
    public $vehicle_color;
    public $vehicle_reg_number;
    public $vehicle_details;
    public $source;
    public $stage;
    public $notes;
    public $created_at;

    public static function tableName(): string
    {
        return 'leads';
    }

    public function attributes(): array
    {
        return [
            'name', 'mobile', 'email', 'address', 'area_id',
            'vehicle_brand', 'vehicle_model', 'vehicle_year',
            'vehicle_color', 'vehicle_reg_number', 'vehicle_details',
            'source', 'stage', 'notes'
        ];
    }
}
