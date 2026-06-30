<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PortofolioSeeder extends Seeder
{
    public function run(): void
    {
        $portofolios = [
            [
                'title' => 'Proyek A',
                'slug' => 'proyek-a',
                'description' => 'Deskripsi singkat proyek A.',
                'content' => 'Konten lengkap proyek A.',
                'order' => 1,
            ],
            [
                'title' => 'Proyek B',
                'slug' => 'proyek-b',
                'description' => 'Deskripsi singkat proyek B.',
                'content' => 'Konten lengkap proyek B.',
                'order' => 2,
            ],
            [
                'title' => 'Proyek C',
                'slug' => 'proyek-c',
                'description' => 'Deskripsi singkat proyek C.',
                'content' => 'Konten lengkap proyek C.',
                'order' => 3,
            ],
        ];

        foreach ($portofolios as $portofolio) {
            DB::table('portofolios')->insert(array_merge($portofolio, [
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
