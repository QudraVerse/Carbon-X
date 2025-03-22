<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Candidat extends Model
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = "candidates";
    public $timestamps = false; // Disable automatic timestamps

    protected $fillable = [
        'user_id', 
        'title', 
        'status', 
        'registration_date', 
        'last_login',
        'profile_photo',
        'date_of_Birth',
        'about',
        'description',
        'experience_time',
        'cv_path',
        'location',
        'CIN',
        'price_range',
        'tags',

    ];

    /**
     * Define the relationship with the User model.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
