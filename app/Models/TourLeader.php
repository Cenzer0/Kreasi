<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TourLeader extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'experience_years', 'languages', 
        'description', 'photo_url', 'certificate_url', 'contact'
    ];
}
