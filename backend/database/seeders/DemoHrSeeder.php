<?php

namespace Database\Seeders;

use App\Models\HR;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoHrSeeder extends Seeder
{
    public function run(): void
    {
        HR::updateOrCreate(
            ['email' => 'hr@demo.local'],
            ['name' => 'Demo HR', 'password' => Hash::make('demo1234')]
        );
    }
}
