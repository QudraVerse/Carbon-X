<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Genralskills extends Model
{
    use HasFactory;

    protected $table = "genralskills";

    protected $fillable = ['name','category','en','fr','ar',];

    public $timestamps = true; // Enable automatic timestamps
}

