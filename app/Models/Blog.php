<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Blog extends Model
{
    use HasApiTokens, Notifiable;

    protected $table = 'blogs';
    protected $fillable = [
        'title',
        'author',
        'image',
        'description',
        'published_date'
    ];

    protected $dates = ['published_date'];
    protected $casts = [
         'images' => 'array'
    ];
}
