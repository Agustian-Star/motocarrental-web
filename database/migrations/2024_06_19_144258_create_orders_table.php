<?php
// database/migrations/YYYY_MM_DD_create_orders_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdersTable extends Migration
{
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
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

    public function down()
    {
        Schema::dropIfExists('orders');
    }
}

