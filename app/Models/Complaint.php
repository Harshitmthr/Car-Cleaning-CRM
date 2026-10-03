<?php

namespace app\Models;

use app\Core\Model;

class Complaint extends Model
{
    public $id;
    public $complaint_number;
    public $customer_id;
    public $description;
    public $priority;
    public $assigned_to;
    public $status;
    public $created_at;

    public static function tableName(): string
    {
        return 'complaints';
    }

    public function attributes(): array
    {
        return [
            'complaint_number', 'customer_id', 'description',
            'priority', 'assigned_to', 'status'
        ];
    }
}
