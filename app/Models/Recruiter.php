<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;


class Recruiter extends Model
{
    use HasApiTokens, HasFactory, Notifiable;
    protected $table = "recruiters";

    protected $fillable = [
        'user_id',
        'company_id',
        'phone_number',
        'status',
        'registration_date',
        'last_login',
        'location',
        'industrie',
        'type_company',
        'ice',
        'social_media',
        'plan',
        'messages_directs_acces_limite',
        'swipes_acces_limite',
        'messages_directs_basic',
        'swipes_acces_basic',
        'messages_directs_premium',
        'swipes_acces_premium',
    ];
    
// In Recruiter model
public function user()
{
    return $this->belongsTo(User::class);
}

// Define the relationship with the Company model
public function company()
{
    return $this->belongsTo(Companies::class, 'company_id');
}
}
