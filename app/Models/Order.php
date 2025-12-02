<?php
// app/Models/Order.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_lengkap',
        'no_handphone',
        'alamat_lengkap',
        'car_id',
        'pilih_supir',
        'durasi_sewa',
        'total_harga',
    ];

    // Relasi ke model Car (mobil)
    public function car()
    {
        return $this->belongsTo(Car::class);
    }
}
