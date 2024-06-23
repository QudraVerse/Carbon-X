<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Career extends Model
{
    use HasFactory;
    protected $table = 'careers';
    protected $fillable = ['title', 'description', 'requirements', 'location', 'status', 'time', 'is_job_offer', 'jobCategory_id','careerCategory_id'];

    public function jobApplications()
    {
        return $this->hasMany(JobApplications::class);
    }
        // Define the relationship with the job category
        public function jobCategory()
        {
            return $this->belongsTo(JobCategories::class, 'jobCategory_id');
        }
    
        // Define the relationship with the career category
        public function careerCategory()
        {
            return $this->belongsTo(CareerCategories::class, 'careerCategory_id');
        }
    

}
