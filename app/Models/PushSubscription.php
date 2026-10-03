<?php

namespace app\Models;

use app\Core\Model;

class PushSubscription extends Model
{
    public $id;
    public $user_id;
    public $customer_id;
    public $endpoint;
    public $p256dh;
    public $auth;
    public $created_at;

    public static function tableName(): string
    {
        return 'push_subscriptions';
    }

    public function attributes(): array
    {
        return ['user_id', 'customer_id', 'endpoint', 'p256dh', 'auth'];
    }
}
