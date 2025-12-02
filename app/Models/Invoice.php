<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Car\Car;

class Invoice extends Model
{
    use HasFactory;

    protected $table = 'sewa_kendaraan'; // Sesuaikan dengan nama tabel yang benar di basis data

    protected $fillable = [
        'car_id',
        'nama_lengkap',
        'no_handphone',
        'alamat_lengkap',
        'pilih_supir',
        'durasi_sewa',
        'total_harga',
    ];

    public function car()
    {
        return $this->belongsTo(Car::class);
    }
}
