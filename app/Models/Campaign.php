<?php

namespace app\Models;

use app\Core\Model;

class Campaign extends Model
{
    public $id;
    public $subject;
    public $body;
    public $audience;
    public $status;
    public $sent_count;
    public $created_by;
    public $created_at;

    public static function tableName(): string
    {
        return 'campaigns';
    }

    public function attributes(): array
    {
        return ['subject', 'body', 'audience', 'status', 'sent_count', 'created_by'];
    }
}
