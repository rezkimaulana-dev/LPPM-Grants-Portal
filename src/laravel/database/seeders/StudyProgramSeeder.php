<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            [
                'code' => 'TI',
                'name' => 'Teknik Informatika & AI',
                'degree' => 'S1',
                'description' => 'Fokus pada kecerdasan buatan terapan, keamanan siber, dan sistem informasi desa.',
                'metric' => '38 Publikasi/Tahun',
            ],
            [
                'code' => 'TE',
                'name' => 'Teknik Elektro & Energi',
                'degree' => 'S1',
                'description' => 'Pengembangan energi surya, jaringan mikrogrid, dan instrumentasi otomasi industri.',
                'metric' => '24 Paten & Purwarupa',
            ],
            [
                'code' => 'AG',
                'name' => 'Agroteknologi Berkelanjutan',
                'degree' => 'S1',
                'description' => 'Riset ketahanan pangan, pemuliaan varietas unggul, dan pertanian presisi.',
                'metric' => '19 Desa Binaan',
            ],
            [
                'code' => 'MJ',
                'name' => 'Manajemen & Ekonomi Lokal',
                'degree' => 'S1',
                'description' => 'Pemberdayaan UMKM, tata kelola koperasi modern, dan analisis kebijakan publik.',
                'metric' => '34 Mitra UMKM',
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::updateOrCreate(['code' => $program['code']], $program);
        }
    }
}
