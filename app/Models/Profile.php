<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'phone', 'address', 'city', 'state', 'postal_code', 'country',
        'shipping_name', 'shipping_address', 'shipping_city', 'shipping_state', 'shipping_postal_code', 'shipping_country',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
