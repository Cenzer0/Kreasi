<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MapsLocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'tour_id', 'type', 'title', 'gmaps_link', 
        'latitude', 'longitude'
    ];

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }
}
