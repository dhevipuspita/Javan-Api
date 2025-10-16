<?php

namespace Database\Seeders;

use App\Models\Kebaya;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KebayaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = \Faker\Factory::create('id_ID');
        for ($i = 0; $i <10; $i++) {
            Kebaya::create([
                'nama_kebaya' => 'Kebaya ' . $faker->colorName, 
                'nama_brand' => $faker->randomElement(['Ayu Collection', 'Bali Ethnic', 'Kebaya Nusantara', 'Anggun Mode']),
                'ukuran' => $faker->randomElement(['M', 'L', 'Jumbo']),
                'kategori' => $faker->randomElement(['Kutu Baru', 'Janggan', 'Modern', 'Tradisional']),
                'harga_sewa' => $faker->numberBetween(250000, 700000), 
            ]);
        }
    }
}
