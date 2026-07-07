<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin User ───────────────────────────────────────────────
        User::updateOrCreate(
            ['is_admin' => true],
            [
                'name' => 'Admin SAGIA',
                'email' => 'pt.sagiacorp@gmail.com',
                'password' => bcrypt('SuksesBersama17'),
            ]
        );

        $this->call(PortofolioSeeder::class);

        // ── Company Profile ──────────────────────────────────────────
        DB::table('company_profiles')->insert([
            'name' => 'PT. Sandi Grup Indonesia',
            'brand_name' => 'SAGIA',
            'tagline' => 'Bertumbuh bersama membangun masa depan bersama',
            'description' => 'PT Sandi Grup Indonesia merupakan perusahaan holding yang hadir untuk menciptakan pertumbuhan bisnis yang berkelanjutan melalui inovasi, kolaborasi, dan pengembangan berbagai sektor strategis. Kami berkomitmen membangun ekosistem bisnis yang memberikan nilai, peluang, dan dampak positif bagi masa depan.',
            'email' => 'info@sagia.id',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // ── Visi ─────────────────────────────────────────────────────
        DB::table('visions')->insert([
            'content' => 'Menjadi perusahaan yang terus tumbuh dan berkembang secara berkelanjutan, berkontribusi positif bagi masyarakat, serta berperan aktif dalam kemajuan peradaban dunia.',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // ── Misi ─────────────────────────────────────────────────────
        $missions = [
            'Menjadi perusahaan yang memiliki nilai bisnis',
            'Membangun bisnis yang profitable & terus berkembang',
            'Mengembangkan peluang investasi & kolaborasi',
            'Mengembangkan sistem dan tim yang kuat',
            'Berinovasi sesuai perkembangan zaman',
        ];

        foreach ($missions as $i => $mission) {
            DB::table('missions')->insert([
                'content' => $mission,
                'order' => $i + 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // ── Bidang Bisnis ─────────────────────────────────────────────
        $sectors = [
            [
                'name' => 'Edukasi',
                'description' => 'Mengembangkan kualitas sumber daya manusia melalui pendidikan dan pelatihan.',
                'order' => 1,
            ],
            [
                'name' => 'Teknologi',
                'description' => 'Menghadirkan solusi digital untuk meningkatkan efisiensi dan daya saing.',
                'order' => 2,
            ],
            [
                'name' => 'Farming',
                'description' => 'Mendorong pertumbuhan sektor pertanian & peternakan yang produktif dan berkelanjutan.',
                'order' => 3,
            ],
            [
                'name' => 'Digital Marketing & Industri Kreatif',
                'description' => 'Menghadirkan solusi kreatif dan strategi digital untuk memperkuat identitas brand, meningkatkan pertumbuhan bisnis, serta menciptakan karya yang bernilai dan berkelanjutan.',
                'order' => 4,
            ],
        ];

        foreach ($sectors as $sector) {
            DB::table('business_sectors')->insert(array_merge($sector, [
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        // ── Anak Perusahaan ──────────────────────────────────────────
        $subsidiaries = [
            ['name' => 'Core Media',          'sector_id' => 4, 'order' => 1],
            ['name' => "San's Farm",           'sector_id' => 3, 'order' => 2],
            ['name' => 'Alurin.id',            'sector_id' => 2, 'order' => 3],
            ['name' => 'Citra Ruang Design Studio', 'sector_id' => 4, 'order' => 4],
            ['name' => 'Lucky Course',         'sector_id' => 1, 'order' => 5],
        ];

        foreach ($subsidiaries as $sub) {
            DB::table('subsidiaries')->insert([
                'business_sector_id' => $sub['sector_id'],
                'name' => $sub['name'],
                'order' => $sub['order'],
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
