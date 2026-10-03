<?php

namespace app\Models;

use app\Core\Model;

class Lead extends Model
{
    public $id;
    public $name;
    public $mobile;
    public $area_id;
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
            'name', 'mobile', 'area_id', 'vehicle_details',
            'source', 'stage', 'notes'
        ];
    }
}
