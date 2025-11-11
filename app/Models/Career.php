<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Career extends Model
{
    use HasApiTokens, Notifiable;

    protected $table = 'careers';

    protected $fillable = [
        'name',
        'qualification',
        'mobile',
        'email',
        'experience',
        'functional_area',
        'current_industry',
        'position',
        'postal_address',
        'resume',
    ];
}
