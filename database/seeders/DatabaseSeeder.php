<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
   public function run()
{
    \App\Models\User::create([
        'name' => 'Fauzan Falah',
        'email' => 'admin@gmail.com',
        'phone' => '6281298669897',
        'address' => 'Ujung Harapan Kav. Daruttaqwa 05/14 Kec. Babelan, Kab. Bekasi',
        'password' => bcrypt('password'),
    ]);

    $this->call([
        KategoriProdukSeeder::class,
    ]);
}
}
