<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BookingParticipant extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id', 'name', 'phone', 'age', 
        'gender', 'shirt_size', 'institution_name'
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
