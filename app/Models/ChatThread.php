<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatThread extends Model
{
    use HasFactory;

    protected $table = "chat_threads";

    protected $fillable = [
        'candidate_id',
        'mission_id',
        'last_message_at',
    ];

    // Relationship to Candidate
    public function candidate()
    {
        return $this->belongsTo(Candidat::class, 'candidate_id');
    }

    public function mission()
    {
        return $this->belongsTo(Mission::class, 'mission_id');
    }
    public function messages()
    {
        return $this->hasMany(ChatMessage::class, 'thread_id');
    }

    public function unreadCounts()
    {
        return $this->hasMany(ChatUnreadCount::class, 'thread_id');
    }
}
