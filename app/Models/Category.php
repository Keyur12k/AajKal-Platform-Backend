<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Category extends Model
{
   use HasApiTokens, Notifiable;

    // 👇 Explicitly define table name
    protected $table = 'categories';

    protected $fillable = [
        'name'
    ];
}
