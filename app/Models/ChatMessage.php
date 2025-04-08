<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class ChatMessage extends Model
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = "chat_messages";

    public $timestamps = false;

    protected $fillable = [
        'thread_id',
        'sender_id',
        'sender_type',
        'message',
        'is_seen',
    ];

    public function thread()
    {
        return $this->belongsTo(ChatThread::class, 'thread_id');
    }

    public function sender()
    {
        return $this->morphTo(null, 'sender_type', 'sender_id');
    }
}
