<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WisataSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('wisatas')->insert([
            [
                'nama' => 'Kertha Gosa',
                'alamat' => 'Semarapura, Klungkung',
                'lat' => -8.53542,
                'lng' => 115.40359,
                'kategori' => 'budaya',
            ],
            [
                'nama' => 'Pura Goa Lawah',
                'alamat' => 'Pesinggahan, Klungkung',
                'lat' => -8.551557,
                'lng' => 115.468844,
                'kategori' => 'budaya',
            ],
            [
                'nama' => 'Pantai Kuta',
                'alamat' => 'Kuta, Badung, Bali',
                'lat' => -8.7177,
                'lng' => 115.1682,
                'kategori' => 'alam',
            ],
            [
                'nama' => 'Pura Tanah Lot',
                'alamat' => 'Beraban, Tabanan, Bali',
                'lat' => -8.6210,
                'lng' => 115.0860,
                'kategori' => 'budaya',
            ],
            [
                'nama' => 'Ubud Monkey Forest',
                'alamat' => 'Ubud, Gianyar, Bali',
                'lat' => -8.519,
                'lng' => 115.263,
                'kategori' => 'alam',
            ],
            [
                'nama' => 'Tegallalang Rice Terrace',
                'alamat' => 'Tegallalang, Gianyar, Bali',
                'lat' => -8.435,
                'lng' => 115.2791,
                'kategori' => 'alam',
            ],
            [
                'nama' => 'Pura Besakih',
                'alamat' => 'Besakih, Karangasem, Bali',
                'lat' => -8.3590,
                'lng' => 115.4483,
                'kategori' => 'budaya',
            ],
            [
                'nama' => 'Pantai Sanur',
                'alamat' => 'Sanur, Denpasar, Bali',
                'lat' => -8.695,
                'lng' => 115.264,
                'kategori' => 'alam',
            ],
            [
                'nama' => 'Danau Batur',
                'alamat' => 'Kintamani, Bangli, Bali',
                'lat' => -8.2664,
                'lng' => 115.3776,
                'kategori' => 'alam',
            ],
            [
                'nama' => 'Pura Ulun Danu Beratan',
                'alamat' => 'Bedugul, Tabanan, Bali',
                'lat' => -8.2820,
                'lng' => 115.1660,
                'kategori' => 'budaya',
            ],
        ]);
    }
}
