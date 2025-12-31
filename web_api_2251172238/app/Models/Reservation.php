<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservation_number',
        'customer_id',
        'reservation_date',
        'number_of_guests',
        'status',
        'table_number',
        'special_requests',
        'subtotal',
        'service_charge',
        'discount',
        'total',
        'payment_method',
        'payment_status',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($reservation) {
            if (empty($reservation->reservation_number)) {
                $reservation->reservation_number = 'RES' . str_pad(
                    Reservation::max('id') + 1,
                    6,
                    '0',
                    STR_PAD_LEFT
                );
            }
        });
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function reservationItems()
    {
        return $this->hasMany(ReservationItem::class);
    }
}
