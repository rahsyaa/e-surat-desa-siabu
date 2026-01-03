<?php

namespace Database\Seeders;

use App\Models\ServiceHour;
use Illuminate\Database\Seeder;

class ServiceHourSeeder extends Seeder
{
    public function run(): void
    {
        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

        foreach ($days as $day) {
            $isOpen = !in_array($day, ['Sabtu', 'Minggu']);
            
            ServiceHour::create([
                'day' => $day,
                'open_time' => $isOpen ? '08:00:00' : null,
                'close_time' => $isOpen ? '16:00:00' : null,
                'is_open' => $isOpen,
            ]);
        }
    }
}
