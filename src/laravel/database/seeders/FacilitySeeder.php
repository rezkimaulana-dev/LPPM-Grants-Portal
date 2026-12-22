<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            [
                'name' => 'Lab Sentral Pengujian',
                'location' => 'Gedung Riset Terpadu Lt. 1',
                'capacity' => '40 orang',
                'description' => 'Peralatan karakterisasi material, spektroskopi, dan uji mutu pangan terakreditasi.',
                'icon' => 'biotech',
            ],
            [
                'name' => 'Sentra HKI & Paten',
                'location' => 'Gedung Riset Terpadu Lt. 2',
                'capacity' => '12 konsultasi/hari',
                'description' => 'Layanan pendampingan drafting paten, hak cipta, dan fasilitasi pendaftaran DJKI.',
                'icon' => 'gavel',
            ],
            [
                'name' => 'Klaster Komputasi Riset',
                'location' => 'Gedung Riset Terpadu Lt. 3',
                'capacity' => '8 node GPU',
                'description' => 'Server GPU bersama dan repositori data terbuka bagi seluruh peneliti internal.',
                'icon' => 'dns',
            ],
            [
                'name' => 'Klinik Publikasi Ilmiah',
                'location' => 'Gedung Riset Terpadu Lt. 2',
                'capacity' => '16 sesi/minggu',
                'description' => 'Bimbingan penyuntingan manuskrip berbahasa Inggris dan pendampingan submit jurnal.',
                'icon' => 'edit_document',
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::updateOrCreate(['name' => $facility['name']], $facility);
        }
    }
}
