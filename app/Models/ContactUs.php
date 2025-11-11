<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class ContactUs extends Model
{
    use HasApiTokens, Notifiable;

    protected $table = 'contact_us';

    protected $fillable = [
        'name',
        'email',
        'message',
        'address', 
        'phone',
        'inquiry_type'
    ];
}
