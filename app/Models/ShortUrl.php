<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShortUrl extends Model
{
    protected $fillable = ['short_code', 'long_url', 'user_id', 'hits'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
