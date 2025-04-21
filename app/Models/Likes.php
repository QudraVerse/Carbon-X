<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Candidat;
class Likes extends Model
{
    use HasFactory;

    protected $table = 'likes'; // Specify the table name if it's different
    public $timestamps = false; // Disable automatic timestamps if not used

    protected $fillable = [
        'candidate_id',
        'mission_id',
        'type',
    ];

    // Relationship to Candidate
    public function candidate()
    {
        return $this->belongsTo(Candidat::class, 'candidate_id');
    }

    // Relationship to Mission
    public function mission()
    {
        return $this->belongsTo(Mission::class, 'mission_id');
    }

    public function userrr()
    {
        return $this->belongsTo(User::class, 'candidate_id', 'id');
    }
}
