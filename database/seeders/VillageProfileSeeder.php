<?php

namespace Database\Seeders;

use App\Models\VillageProfile;
use Illuminate\Database\Seeder;

class VillageProfileSeeder extends Seeder
{
    public function run(): void
    {
        VillageProfile::create([
            'village_name' => 'Desa Siabu',
            'district' => 'Kecamatan Salo',
            'regency' => 'Kabupaten Bangkinang',
            'province' => 'Riau',
            'postal_code' => '11111',
            'phone' => '081122334455',
            'email' => 'desa.siabu@example.com',
            'address' => 'Jl. Jalan Telp. 081122334455 Kode Pos 11111',
            'vision' => 'Menjadi desa yang maju, mandiri, dan sejahtera',
            'mission' => 'Meningkatkan kualitas pelayanan publik melalui digitalisasi',
            'description' => 'Desa Siabu merupakan desa yang berlokasi di Kecamatan Salo, Kabupaten Bangkinang, Provinsi Riau.',
            'village_head_name' => 'H. BUDI',
            'village_head_nip' => '123456789',
        ]);
    }
}