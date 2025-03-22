<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Experiencecandidates extends Model
{
    use HasApiTokens, HasFactory, Notifiable;
    protected $table = "experience_candidates";
    public $timestamps = false; // Disable automatic timestamps
    protected $fillable = ['user_id','title', 'description', 'entreprise', 'date_debut', 'date_fin','still_in_job',];
    

}

