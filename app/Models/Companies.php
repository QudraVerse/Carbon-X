<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Companies extends Model
{
    use HasApiTokens, HasFactory, Notifiable;
    protected $table = "companies";

    protected $fillable = ['user_id','company_name','description','contact_person','email', 'phone_number', 'industry', 'status', 'registration_date', 'last_interaction','logo','created_at',];
    

}
