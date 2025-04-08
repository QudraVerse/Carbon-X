<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class ChatUnreadCount extends Model
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = "chat_unread_counts";

    public $timestamps = false;

    protected $fillable = [
        'thread_id',
        'user_id',
        'user_type',
        'unread_count',
    ];

    public function thread()
    {
        return $this->belongsTo(ChatThread::class, 'thread_id');
    }

    public function user()
    {
        return $this->morphTo(null, 'user_type', 'user_id');
    }
}
