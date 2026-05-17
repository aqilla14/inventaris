<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBarangKeluarsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
   Schema::create('barang_keluar', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('barang_id');
    $table->integer('jumlah_keluar');
    $table->date('tanggal_keluar');
    $table->timestamps();
});

}


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('barang_keluars');
    }
}
