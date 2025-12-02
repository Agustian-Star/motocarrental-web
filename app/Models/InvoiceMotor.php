<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Motors\Motors;

class InvoiceMotor extends Model
{
    use HasFactory;

    protected $table = 'invoices'; // Sesuaikan dengan nama tabel yang benar di basis data

    protected $fillable = [
        'motor_id',
        'nama_lengkap',
        'no_handphone',
        'alamat_lengkap',
        'durasi_sewa',
        'total_harga',
    ];

    public function motor()
    {
        return $this->belongsTo(Motors::class, 'motor_id');
    }
}
