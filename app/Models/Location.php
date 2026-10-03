<?php

namespace app\Models;

use app\Core\Model;

class Location extends Model
{
    public $id;
    public $name;
    public $description;
    public $created_at;

    public static function tableName(): string
    {
        return 'locations';
    }

    public function attributes(): array
    {
        return ['name', 'description'];
    }
}
