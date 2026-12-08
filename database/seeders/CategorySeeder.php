<?php

namespace Database\Seeders;
use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $daftarKategori = [
                [        
                'nama' => 'Berita',
                'deskripsi' => 'Informasi terkini, fakta akurat, dan peristiwa terhangat yang wajib kamu tahu hari ini'
                ],
                [
                'nama' => 'Opini',
                'deskripsi' => 'Ruang diskusi terbuka, sudut pandang kritis, dan gagasan segar dari berbagai perspektif.'
                ], 
                [
                'nama' => 'Komunitas',
                'deskripsi' => 'Wadah kolaborasi, cerita inspiratif, dan kabar terbaru dari gerakan serta warga sekitar.'
                ], 
                [
                'nama' => 'Kreatif',
                'deskripsi' => 'Eksplorasi seni, budaya pop, inovasi, dan karya-karya unik dari para kreator lokal maupun global.'
                ]
        ];


        foreach ($daftarKategori as $kategori) {
            Category::create($kategori);
        }
    }
}