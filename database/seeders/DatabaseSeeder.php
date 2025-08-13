<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\SWMS;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(UserSeeder::class);
        $this->call(ProjectSeeder::class);
        $this->call(ClientSeeder::class);
        $this->call(AddressesSeeder::class);
        $this->call(JobSeeder::class);
        $this->call(SWMSTemplateSeeder::class);
    }
}
