<?php

namespace Database\Seeders;

use App\Models\rumah_sakit;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class rumahsakitseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        rumah_sakit::create([
            'nama_rumah_sakit' => 'RS Umum Sejahtera',
            'alamat' => 'Jl. Merdeka No. 10',
            'email' => 'rssejahtera@mail.com',
            'telepon' => '08123456789',
        ]);
    }
}
