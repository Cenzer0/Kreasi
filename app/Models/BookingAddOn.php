<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BookingAddOn extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id', 'add_on_id', 'qty', 'subtotal'
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function addon(): BelongsTo
    {
        return $this->belongsTo(AddOn::class, 'add_on_id');
    }
}
