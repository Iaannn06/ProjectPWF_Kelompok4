<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProdukTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::create('produk', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('id_kategori');
        $table->string('gambar')->nullable();
        $table->string('nama_produk')->nullable();
        $table->text('deskripsi')->nullable();
        $table->integer('harga_jual')->default(0);
        $table->softDeletes();
        $table->timestamps();

        $table->foreign('id_kategori')->references('id')->on('kategori')->onDelete('cascade');
    });
}

public function down()
{
    Schema::dropIfExists('produk');
}
}
