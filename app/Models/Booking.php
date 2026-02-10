<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'cashier_name',
        'room_type',
        'room_number',
        'check_in',
        'check_out',
        'nights',
        'subtotal',
        'discount_percent',
        'discount_amount',
        'tax',
        'total',
    ];
}
