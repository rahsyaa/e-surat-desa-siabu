<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus semua user dulu
        User::query()->delete();


        // Admin
        User::create([
            'nik' => '1234567890123456',
            'name' => 'Administrator',
            'email' => 'admin@desasiabu.com',
            'phone' => '081234567890',
            'password' => Hash::make('password'), // PENTING: Hash password
            'gender' => 'Laki-Laki',
            'place_of_birth' => 'Bangkinang',
            'date_of_birth' => '1980-01-01',
            'religion' => 'Islam',
            'occupation' => 'Administrator',
            'address' => 'Jalan Desa No. 1', // ✅ WAJIB
            'rt' => '001',                  // ✅ WAJIB
            'role' => 'admin',              // ✅ FIX: Explicit Role
        ]);

        // Staff
        User::create([
            'nik' => '1234567890123457',
            'name' => 'Staff Desa',
            'email' => 'staff@desasiabu.com',
            'phone' => '081234567891',
            'password' => Hash::make('password'),
            'gender' => 'Perempuan',
            'place_of_birth' => 'Bangkinang',
            'date_of_birth' => '1985-05-15',
            'religion' => 'Islam',
            'occupation' => 'Staff Administrasi',
            'address' => 'Jalan Desa No. 1', // ✅ WAJIB
            'rt' => '001',                  // ✅ WAJIB
            'role' => 'staff',              // ✅ FIX: Explicit Role
        ]);

        // Kepala Desa
        User::create([
            'nik' => '1234567890123458',
            'name' => 'H. BUDI',
            'email' => 'kades@desasiabu.com',
            'phone' => '081234567892',
            'password' => Hash::make('password'),
            'gender' => 'Laki-Laki',
            'place_of_birth' => 'Bangkinang',
            'date_of_birth' => '1970-12-20',
            'religion' => 'Islam',
            'occupation' => 'Kepala Desa',
            'address' => 'Jalan Desa No. 1', // ✅ WAJIB
            'rt' => '001',                  // ✅ WAJIB
            'role' => 'kepala_desa',        // ✅ FIX: Explicit Role
        ]);

        // Warga
        User::create([
            'nik' => '1234567890123459',
            'name' => 'TAEHYUNG',
            'email' => 'taehyung@example.com',
            'phone' => '081234567893',
            'password' => Hash::make('password'),
            'gender' => 'Laki-Laki',
            'place_of_birth' => 'Bangkinang',
            'date_of_birth' => '1995-12-31',
            'religion' => 'Kristen',
            'occupation' => 'Idol',
            'address' => 'Jalan Desa No. 1', // ✅ WAJIB
            'rt' => '001',                  // ✅ WAJIB
            'role' => 'warga',              // ✅ FIX: Explicit Role
        ]);

        // Output untuk testing
        $this->command->info('✅ Users created successfully!');
        $this->command->info('');
        $this->command->info('📋 LOGIN CREDENTIALS:');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->info('👤 ADMIN');
        $this->command->info('   NIK: 1234567890123456');
        $this->command->info('   Password: password');
        $this->command->info('');
        $this->command->info('👤 STAFF');
        $this->command->info('   NIK: 1234567890123457');
        $this->command->info('   Password: password');
        $this->command->info('');
        $this->command->info('👤 KEPALA DESA');
        $this->command->info('   NIK: 1234567890123458');
        $this->command->info('   Password: password');
        $this->command->info('');
        $this->command->info('👤 WARGA');
        $this->command->info('   NIK: 1234567890123459');
        $this->command->info('   Password: password');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
    }
}