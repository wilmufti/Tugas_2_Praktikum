<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class mahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
                DB::table('mahasiswa')->insert([
            [
                'Nama' => 'Wildan Mufti Brawijaya',
                'NPM' => '2310631170121',
                'Program Studi' => 'Informatika',
                'Fakultas' => 'Ilmu Komputer',
                'Semester' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'Nama' => 'pitkamoonen',
                'NPM' => '1234567891011',
                'Program Studi' => 'Pendidikan Komputer',
                'Fakultas' => 'Ilmu Komputer',
                'Semester' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'Nama' => 'Maadteraahka',
                'NPM' => '1110987654321',
                'Program Studi' => 'Teknik Komputer',
                'Fakultas' => 'Ilmu Komputer',
                'Semester' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

    }
}
