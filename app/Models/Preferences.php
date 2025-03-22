<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Preferences extends Model
{
    use HasFactory;

    protected $table = "preferences";

    protected $fillable = [
        'user_id', 
        'temps_plein', 
        'temps_partiel', 
        'freelance', 
        'presencial', 
        'hybride', 
        'a_distance', 
        'commencer_immediatement',
        'mobility',  
        'preavis', 
        'mission_id', 
        'salarytemps_plein', 
        'salarytemps_partiel', 
        'salaryfreelance', 
        'currency',
    ];

    protected $casts = [
        'salarytemps_plein' => 'array', // Cast JSON as array
        'salarytemps_partiel' => 'array', // Cast JSON as array
        'salaryfreelance' => 'array', // Cast JSON as array
    ];

    public $timestamps = true; // Enable automatic timestamps
}



