<?php

namespace Database\Seeders;

use App\Models\LetterType;
use Illuminate\Database\Seeder;

class LetterTypeSeeder extends Seeder
{
    public function run(): void
    {
        $letterTypes = [
            [
                'code' => 'SKU',
                'name' => 'Surat Keterangan Usaha',
                'description' => 'Surat keterangan yang menyatakan bahwa seseorang memiliki usaha',
                'requirements' => "- Fotocopy KTP\n- Pas Foto 3x4 (2 lembar)\n- Surat Pengantar RT/RW",
                'processing_days' => 3,
                'is_active' => true,
            ],
            [
                'code' => 'SKD',
                'name' => 'Surat Keterangan Domisili',
                'description' => 'Surat keterangan tempat tinggal/domisili',
                'requirements' => "- Fotocopy KTP\n- Fotocopy KK\n- Surat Pengantar RT/RW",
                'processing_days' => 2,
                'is_active' => true,
            ],
            [
                'code' => 'SKTM',
                'name' => 'Surat Keterangan Tidak Mampu',
                'description' => 'Surat keterangan untuk menyatakan kondisi ekonomi kurang mampu',
                'requirements' => "- Fotocopy KTP\n- Fotocopy KK\n- Surat Pengantar RT/RW\n- Foto rumah",
                'processing_days' => 3,
                'is_active' => true,
            ],
            [
                'code' => 'SKBK',
                'name' => 'Surat Keterangan Berkelakuan Baik',
                'description' => 'Surat keterangan kelakuan baik warga',
                'requirements' => "- Fotocopy KTP\n- Pas Foto 4x6 (2 lembar)\n- Surat Pengantar RT/RW",
                'processing_days' => 3,
                'is_active' => true,
            ],
            [
                'code' => 'SKLH',
                'name' => 'Surat Keterangan Lapor Hajatan',
                'description' => 'Surat pelaporan untuk mengadakan acara hajatan',
                'requirements' => "- Fotocopy KTP\n- Fotocopy KK\n- Surat Pengantar RT/RW",
                'processing_days' => 2,
                'is_active' => true,
            ],
            [
                'code' => 'SKP',
                'name' => 'Surat Keterangan Perhiasan',
                'description' => 'Surat keterangan kepemilikan perhiasan',
                'requirements' => "- Fotocopy KTP\n- Foto perhiasan\n- Surat Pengantar RT/RW",
                'processing_days' => 3,
                'is_active' => true,
            ],
            [
                'code' => 'SKPS',
                'name' => 'Surat Keterangan Pengantar SKCK',
                'description' => 'Surat pengantar untuk pembuatan SKCK',
                'requirements' => "- Fotocopy KTP\n- Pas Foto 4x6 (3 lembar)\n- Surat Pengantar RT/RW",
                'processing_days' => 2,
                'is_active' => true,
            ],
        ];

        foreach ($letterTypes as $type) {
            LetterType::create($type);
        }
    }
}
