<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

final class Account extends Authenticatable
{
    protected $connection = 'pgsql';

    protected $table = 'auth.user_account';

    protected $primaryKey = 'account_id';

    protected $keyType = 'string';

    public $incrementing = false;

    public $timestamps = false;

    protected $hidden = ['password_hash'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'created_at' => 'immutable_datetime'];
    }

    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }
}
