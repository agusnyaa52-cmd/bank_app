<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Teller extends Authenticatable
{
    use HasApiTokens;

    protected $table = 'teller';

    public $timestamps = false;

    protected $fillable = [
        'cabang_id',
        'nip',
        'nama',
        'password_hash',
        'status',
    ];

    protected $hidden = [
        'password_hash',
    ];

    public function getAuthPassword()
    {
        return $this->password_hash;
    }
}