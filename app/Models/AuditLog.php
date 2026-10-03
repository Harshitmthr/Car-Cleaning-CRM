<?php

namespace app\Models;

use app\Core\Model;

class AuditLog extends Model
{
    public $id;
    public $user_id;
    public $action_type;
    public $entity;
    public $entity_id;
    public $previous_value;
    public $new_value;
    public $ip_address;
    public $created_at;

    public static function tableName(): string
    {
        return 'audit_logs';
    }

    public function attributes(): array
    {
        return [
            'user_id', 'action_type', 'entity', 'entity_id',
            'previous_value', 'new_value', 'ip_address'
        ];
    }
}
