<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'email',
        'telephone',
        'organization',
        'address',
        'sujet',
        'message',
    ];

    // Optionally, you can specify the table if it differs from the default
    protected $table = 'contacts';
}
