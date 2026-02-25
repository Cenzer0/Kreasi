<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AddOn extends Model
{
    use HasFactory;

    protected $fillable = [
        'category', 'name', 'description', 
        'price', 'stock', 'minimum_order', 'is_active'
    ];
}
