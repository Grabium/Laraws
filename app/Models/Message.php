<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = [
        'talk_id',
        'sender_user_id',
        'content',
    ];
}
