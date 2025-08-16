<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'booking';

    protected $fillable = [
        'user_id',
        'lapangan_id',
        'tanggal_booking',
        'tanggal_main',
        'jam_mulai',
        'jam_selesai',
        'total_biaya',
        'status_booking'
    ];

    protected $casts = [
        'tanggal_main' => 'datetime',
        'tanggal_booking' => 'datetime',
        'jam_mulai' => 'string',
        'jam_selesai' => 'string',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'booking_id');
    }

    public function lapangan()
    {
        return $this->belongsTo(Lapangan::class);
    }
}
