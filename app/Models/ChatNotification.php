<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class ChatNotification extends Model
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = "chat_notifications";

    public $timestamps = false;

    protected $fillable = [
        'thread_id',
        'recipient_id',
        'recipient_type',
        'message',
        'is_read',
    ];

    public function thread()
    {
        return $this->belongsTo(ChatThread::class, 'thread_id');
    }

    public function recipient()
    {
        return $this->morphTo(null, 'recipient_type', 'recipient_id');
    }
}
