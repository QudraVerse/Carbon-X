<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Mission extends Model
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = "mission";
    public $timestamps = false; // Disable automatic timestamps

    protected $fillable = [
        'user_id',
        'recruiter_id',
        'title',
        'description',
        'date_debut',
        'Exigences',
        'benefits',
        'experienceLevel',
        'tags',
        'location',
        'price_range',
    ];

    // In Mission model
public function recruiter()
{
    return $this->belongsTo(Recruiter::class);
}
    // Define the relationship between Mission and Skills
    public function skills()
    {
        return $this->hasMany(Skills::class, 'mission_id');
    }
public function preferences()
{
    return $this->hasOne(Preferences::class); // Adjust the relation if it's different (e.g., hasMany, belongsTo, etc.)
}
}
