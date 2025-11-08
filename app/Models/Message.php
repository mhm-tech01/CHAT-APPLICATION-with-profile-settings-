<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'conversation_id',
        'message',
    ];

    // Each message belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    // Each message belongs to a conversation
    public function conversation()
    {
        return $this->belongsTo(Conversation::class);
    }

}
