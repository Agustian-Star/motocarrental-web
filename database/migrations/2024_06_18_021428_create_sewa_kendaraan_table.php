<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sewa_kendaraan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('car_id')->constrained('cars')->onDelete('cascade'); // Asosiasi dengan tabel mobil
            $table->string('nama_lengkap');
            $table->string('no_handphone');
            $table->text('alamat_lengkap');
            $table->enum('pilih_supir', ['tanpa_supir', 'dengan_supir']);
            $table->integer('durasi_sewa'); // in days
            $table->decimal('total_harga', 10, 2); // decimal with precision of 10 and scale of 2
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sewa_kendaraan');
    }
};
