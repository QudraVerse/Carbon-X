<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobApplications extends Model
{
    use HasFactory;
    
    protected $fillable = ['career_id', 'name', 'email', 'phone', 'cv', 'message', 'status'];

    public function career()
    {
        return $this->belongsTo(career::class, 'career_id');
    }
}
