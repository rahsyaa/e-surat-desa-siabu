<?php

// File: app/Console/Commands/TestLogin.php (NEW - Command untuk test login)

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class TestLogin extends Command
{
    protected $signature = 'auth:test {nik}';
    protected $description = 'Test if NIK and password work';

    public function handle()
    {
        $nik = $this->argument('nik');
        
        $user = User::where('nik', $nik)->first();

        if (!$user) {
            $this->error("❌ User with NIK {$nik} not found!");
            return;
        }

        $this->info("✅ User found!");
        $this->info("Name: {$user->name}");
        $this->info("Email: {$user->email}");
        $this->info("Role: {$user->role}");
        $this->info("");

        $password = $this->secret('Enter password to test');

        if (Hash::check($password, $user->password)) {
            $this->info("✅ Password is CORRECT!");
        } else {
            $this->error("❌ Password is WRONG!");
            
            // Reset password option
            if ($this->confirm('Do you want to reset password to "password"?')) {
                $user->update(['password' => Hash::make('password')]);
                $this->info("✅ Password has been reset to: password");
            }
        }
    }
}
