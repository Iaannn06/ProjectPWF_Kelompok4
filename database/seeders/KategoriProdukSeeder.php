<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class KategoriProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
{
    $kategori = \App\Models\Kategori::create(['nama_kategori' => 'Elektronik']);
    \App\Models\Produk::create([
        'nama_produk' => 'Smartphone X',
        'id_kategori' => $kategori->id,
        'harga_jual'  => 2500000,
        'deskripsi'   => 'Hp Android terbaru',
        'gambar'      => 'smartphone.jpg',
    ]);
}
}
