<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class lapangan extends Model
{
    use HasFactory;

    protected $table = 'lapangans';

    protected $fillable = [
        'nama',
        'harga_per_jam',
        'status',
        'gambar',
    ];

    public function booking()
    {
        return $this->belongsToMany(Booking::class, 'booking', 'lapangan_id', 'user_id')
            ->withPivot('tanggal_booking', 'tanggal_main', 'jam_mulai', 'jam_selesai', 'total_biaya', 'status_booking');
    }
}
