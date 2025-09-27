<?php

namespace Database\Seeders;

use App\Models\Departemen;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartemenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Departemen::create([
            'kode' => 'D001',
            'nama' => 'Infrastruktur dan Aplikasi',
        ]);
        Departemen::create([
            'kode' => 'D002',
            'nama' => 'Statistika',
        ]);
        Departemen::create([
            'kode' => 'D003',
            'nama' => 'Informasi dan Komunikasi',
        ]);
    }
}
