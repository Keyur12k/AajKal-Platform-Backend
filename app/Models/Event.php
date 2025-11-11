<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Event extends Model
{
    use HasApiTokens, Notifiable;

    public $timestamps = false;
    protected $table = 'events';
    protected $fillable = ['title', 'description', 'date', 'images'];
    protected $casts = [
        'date' => 'datetime',
        'images' => 'array', // Assuming images is stored as a JSON array
    ];
}
