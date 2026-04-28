<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invite extends Model
{
    protected $fillable = [
        'name',
        'email',
        'token',
        'user_id',
        'role',
        'status'
    ];
}
