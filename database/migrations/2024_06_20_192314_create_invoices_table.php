<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvoicesTable extends Migration
{
    public function up()
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('motor_id')->constrained('motors'); // Ubah menjadi 'motors' jika tabelnya adalah 'motors'
            $table->string('nama_lengkap');
            $table->string('no_handphone');
            $table->text('alamat_lengkap');
            $table->integer('durasi_sewa');
            $table->decimal('total_harga', 10, 2); // decimal with precision of 10 and scale of 2
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('invoices');
    }
}
