<?php

// File: app/Console/Commands/CreateTestUser.php (NEW - Command untuk create user manual)

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateTestUser extends Command
{
    protected $signature = 'user:create-test';
    protected $description = 'Create test users with default credentials';

    public function handle()
    {
        $this->info('Creating test users...');

        $users = [
            [
                'nik' => '1234567890123456',
                'name' => 'Administrator',
                'email' => 'admin@desasiabu.com',
                'role' => 'admin',
            ],
            [
                'nik' => '1234567890123457',
                'name' => 'Staff Desa',
                'email' => 'staff@desasiabu.com',
                'role' => 'staff',
            ],
            [
                'nik' => '1234567890123458',
                'name' => 'H. BUDI',
                'email' => 'kades@desasiabu.com',
                'role' => 'kepala_desa',
            ],
            [
                'nik' => '1234567890123459',
                'name' => 'TAEHYUNG',
                'email' => 'taehyung@example.com',
                'role' => 'warga',
            ],
        ];

        foreach ($users as $userData) {
            $user = User::where('nik', $userData['nik'])->first();
            
            if ($user) {
                $this->warn("User {$userData['name']} already exists, updating...");
                $user->update([
                    'password' => Hash::make('password'),
                ]);
            } else {
                User::create([
                    'nik' => $userData['nik'],
                    'name' => $userData['name'],
                    'email' => $userData['email'],
                    'phone' => '0812345678' . substr($userData['nik'], -2),
                    'password' => Hash::make('password'),
                    'gender' => 'Laki-Laki',
                    'place_of_birth' => 'Bangkinang',
                    'date_of_birth' => '1990-01-01',
                    'religion' => 'Islam',
                    'occupation' => $userData['role'] === 'warga' ? 'Warga' : ucfirst(str_replace('_', ' ', $userData['role'])),
                    'marital_status' => 'Belum Menikah',
                    'address' => 'Jalan Desa',
                    'rt' => '001',
                    'rw' => '001',
                    'village' => 'Siabu',
                    'district' => 'Salo',
                    'regency' => 'Bangkinang',
                    'province' => 'Riau',
                    'postal_code' => '11111',
                    'role' => $userData['role'],
                ]);
                $this->info("✅ Created {$userData['name']}");
            }
        }

        $this->info('');
        $this->info('✅ All test users created/updated!');
        $this->info('');
        $this->info('📋 LOGIN CREDENTIALS:');
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->info('All users use password: password');
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        
        foreach ($users as $userData) {
            $this->info("👤 {$userData['name']} ({$userData['role']})");
            $this->info("   NIK: {$userData['nik']}");
        }
    }
}