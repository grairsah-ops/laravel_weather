<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Admin extends Authenticatable
{
    use HasApiTokens;

    protected $fillable = [
        'login',
        'email',
        'hash_pass',
    ];

    protected $hidden = [
        'hash_pass',
    ];

    public function getAuthPassword(): string
    {
        return $this->hash_pass;
    }
}
