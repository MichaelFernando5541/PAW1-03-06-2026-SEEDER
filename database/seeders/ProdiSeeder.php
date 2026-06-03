<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Prodi;
use App\Models\Fakultas;

class ProdiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $Prodi = [
            [
                'nama_prodi' => 'Sistem Informasi',
                'nama_kaprodi'=> 'Ir Akiong S.H',
                'alias_prodi'=> 'SI',
                'photo_kaprodi'=> 'default.jpg', // Diubah dari null menjadi string
            ],
            [
                'nama_prodi' => 'Sistem Informasi',
                'nama_kaprodi'=> 'Ir Angok S.H',
                'alias_prodi'=> 'SI',
                'photo_kaprodi'=> 'default.jpg', // Diubah dari null menjadi string
            ],
            [
                'nama_prodi' => 'Teknik Informatika',
                'nama_kaprodi'=> 'Dr.Ir Asiong S.H',
                'alias_prodi'=> 'TI',
                'photo_kaprodi'=> 'default.jpg', // Diubah dari null menjadi string
            ],
            [
                'nama_prodi' => 'Teknik Informatika',
                'nama_kaprodi'=> 'Dr.Ir Asui S.H',
                'alias_prodi'=> 'TI',
                'photo_kaprodi'=> 'default.jpg', // Diubah dari null menjadi string
            ],
        ];

        foreach ($Prodi as $item){
            // Mengambil ID Fakultas secara acak
            $item['fakultas_id'] = Fakultas::inRandomOrder()->first()->id;

            Prodi::create($item);
        }
    }
}
