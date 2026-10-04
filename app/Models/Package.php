<?php

namespace app\Models;

use app\Core\Model;

class Package extends Model
{
    public $id;
    public $name;
    public $description;
    public $price;
    public $frequency;
    public $image_url;
    public $features;
    public $created_at;

    public static function tableName(): string
    {
        return 'packages';
    }

    public function attributes(): array
    {
        return ['name', 'description', 'price', 'frequency', 'image_url', 'features'];
    }
}
