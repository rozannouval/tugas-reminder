<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Tugas;
use Faker\Factory as Faker;

use function Laravel\Prompts\text;

class TugasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    public function run(): void
    {
        $pilihanTugas = [
            'Membuat ERD dan Relasi Database',
            'Slicing UI/UX ke HTML CSS',
            'Menyusun Laporan Praktikum',
            'Instalasi Laravel dan Konfigurasi',
            'Mengerjakan Soal Algoritma Dasar'
            ];
            
            $pilihanCatatan = [
                'Kumpulkan dalam format PDF.',
                'Dilarang copy paste milik teman.',
                'Push source code ke GitHub.',
                'Jangan lupa cantumkan referensi.',
                null,
                ];

        $faker = Faker::create('id_ID');

        for ($i = 0; $i < 200; $i++) {
            Tugas::create([
                'nama_tugas' => $faker->randomElement($pilihanTugas) . ' - Pertemuan ' . $faker->numberBetween(1, 5),
                'due_date' => $faker->dateTimeBetween('now', '+2 months')->format('Y-m-d'), // tgl acak dari hari ini sampe 2 bulan ke depan
                'reference' => $faker->numerify('https://lms.stmik-mi.ac.id/kelas/13##'),
                'status' => $faker->boolean(40),
                'nama_kelas' => $faker->randomElement(['D2025', 'E2025', 'F2025', 'G2025', 'H2025']),
                'notes' => $faker->randomElement($pilihanCatatan),
            ]);
        }
    }
}
