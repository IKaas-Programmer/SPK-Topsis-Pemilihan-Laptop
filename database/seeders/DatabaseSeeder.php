<?php

namespace Database\Seeders;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $kriteriaData = [
            ['kode' => 'C1', 'nama' => 'Harga Laptop',       'tipe' => 'cost',    'bobot' => 25, 'satuan' => 'Juta Rp'],
            ['kode' => 'C2', 'nama' => 'Performa CPU',       'tipe' => 'benefit', 'bobot' => 25, 'satuan' => 'Skor 1-100'],
            ['kode' => 'C3', 'nama' => 'Kapasitas RAM',      'tipe' => 'benefit', 'bobot' => 20, 'satuan' => 'GB'],
            ['kode' => 'C4', 'nama' => 'Daya Tahan Baterai', 'tipe' => 'benefit', 'bobot' => 15, 'satuan' => 'Jam'],
            ['kode' => 'C5', 'nama' => 'Berat Laptop',       'tipe' => 'cost',    'bobot' => 15, 'satuan' => 'Kg'],
        ];

        $kriteriaMap = [];
        foreach ($kriteriaData as $k) {
            $kriteriaMap[$k['kode']] = Kriteria::create($k)->id;
        }

        $alternatifData = [
            ['kode' => 'A1', 'nama' => 'ASUS Zenbook 14 OLED', 'merek' => 'ASUS',   'deskripsi' => 'Core Ultra 5, RAM 16 GB, Layar OLED 14 inci, bobot 1,28 Kg'],
            ['kode' => 'A2', 'nama' => 'Lenovo LOQ 15',        'merek' => 'Lenovo', 'deskripsi' => 'Core i7 / Ryzen 7 HX, RAM 16 GB, GPU Diskrit, bobot 2,38 Kg'],
            ['kode' => 'A3', 'nama' => 'Apple MacBook Air M3', 'merek' => 'Apple',  'deskripsi' => 'Chip Apple M3, Unified Memory 16 GB, baterai awet, bobot 1,24 Kg'],
            ['kode' => 'A4', 'nama' => 'Acer Aspire 5 Slim',   'merek' => 'Acer',   'deskripsi' => 'Intel Core i5, RAM 8 GB, desain standar 14 inci, bobot 1,75 Kg'],
            ['kode' => 'A5', 'nama' => 'HP Pavilion Aero 13',  'merek' => 'HP',     'deskripsi' => 'AMD Ryzen 5, RAM 16 GB, bodi magnesium super ringan 0,99 Kg'],
        ];

        $alternatifMap = [];
        foreach ($alternatifData as $a) {
            $alternatifMap[$a['kode']] = Alternatif::create($a)->id;
        }

        $matriksX = [
            'A1' => ['C1' => 15.5, 'C2' => 85, 'C3' => 16, 'C4' => 13, 'C5' => 1.28],
            'A2' => ['C1' => 14.0, 'C2' => 95, 'C3' => 16, 'C4' => 6,  'C5' => 2.38],
            'A3' => ['C1' => 18.5, 'C2' => 90, 'C3' => 16, 'C4' => 17, 'C5' => 1.24],
            'A4' => ['C1' => 8.5,  'C2' => 72, 'C3' => 8,  'C4' => 9,  'C5' => 1.75],
            'A5' => ['C1' => 12.5, 'C2' => 82, 'C3' => 16, 'C4' => 11, 'C5' => 0.99],
        ];

        foreach ($matriksX as $kodeAlt => $nilaiKriteria) {
            foreach ($nilaiKriteria as $kodeKrit => $nilai) {
                Penilaian::create([
                    'alternatif_id' => $alternatifMap[$kodeAlt],
                    'kriteria_id'   => $kriteriaMap[$kodeKrit],
                    'nilai'         => $nilai,
                ]);
            }
        }
    }
}
