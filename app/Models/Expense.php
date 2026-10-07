<?php

namespace app\Models;

use app\Core\Model;

class Expense extends Model
{
    public $id;
    public $category;
    public $amount;
    public $date;
    public $description;
    public $staff_id;
    public $created_by;
    public $created_at;

    public static function tableName(): string
    {
        return 'expenses';
    }

    public function attributes(): array
    {
        return [
            'category', 'amount', 'date', 'description', 'staff_id', 'created_by'
        ];
    }
}
