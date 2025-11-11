<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Product extends Model
{
    use HasApiTokens, Notifiable;
    
    protected $fillable = [
        'name',
        'category_id',
        'price',
        'fake_price',
        'description',
        'images',
        'sizes',
        'use', 
        'masterbox',
        'masterbox_size',
    ];

    protected $casts = [
        'images' => 'array',
         'sizes' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
