<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Talk extends Model
{
    protected $fillable = [
        'connection',
        'creator_user_id',
        'guest_user_id',
    ];
}
