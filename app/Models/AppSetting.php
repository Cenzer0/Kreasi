<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppSetting extends Model
{
    protected $fillable = [
        'name', 'about_us', 'contact_address', 'contact_phone',
        'contact_email', 'social_instagram', 'social_facebook', 'social_tiktok',
        'bank_name_1', 'bank_account_1', 'bank_holder_1',
        'bank_name_2', 'bank_account_2', 'bank_holder_2',
        'payment_instructions',
    ];
}
