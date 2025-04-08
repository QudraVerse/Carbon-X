<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use App\Models\likes;
use App\Models\Matchs;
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
        'plan',
        'messages_directs_acces_limite',
        'swipes_acces_limite',
        'messages_directs_premium',
        'swipes_acces_premium',

    ];

    /**
     * Define the relationship with the User model.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


        // Relationship to Likes
        public function likes()
        {
            return $this->hasMany(Likes::class, 'candidate_id');
        }
    
        // Relationship to Matchs
        public function matches()
        {
            return $this->hasMany(Matchs::class, 'candidate_id');
        }
}
