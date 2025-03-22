<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Skills extends Model
{
    use HasFactory;

    protected $table = "skills";

    protected $fillable = ['user_id', 'name', 'level', 'category', 'mission_id'];

    public $timestamps = true; // Enable automatic timestamps

    public function mission()
    {
        return $this->belongsTo(Mission::class, 'mission_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

