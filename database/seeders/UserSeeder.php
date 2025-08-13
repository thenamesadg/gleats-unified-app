<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Gary Scott',
            'email' => 'garyscott@gleats.com',
            'password' => bcrypt('kZ79r9k0D082NiY'),
            'phone' => '0429777668',
            'mobile' => '0429777668',
            'address' => 'PO Box 315 Nathan Old 4111',
            'role' => 'manager'
        ]);
        
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'phone' => '1234567890',
            'mobile' => '0455504681',
            'address' => '27 Clarence Avenue Chatswood QLD 2067',
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'Employee',
            'email' => 'employee@gmail.com',
            'password' => bcrypt('password'),
            'phone' => '0401126049',
            'mobile' => '0455564638',
            'address' => '45 Macquarie Road Parramatta QLD 2150',
            'role' => 'employee'
        ]);

        User::create([
            'name' => 'Manager',
            'email' => 'manager@gmail.com',
            'password' => bcrypt('password'),
            'phone' => '0401126049',
            'mobile' => '0455551915',
            'address' => '88 George Street Newtown QLD 2042',
            'role' => 'manager'
        ]);

        User::create([
            'name' => 'Contractor',
            'email' => 'contractor@gmail.com',
            'password' => bcrypt('password'),
            'phone' => '0401126049',
            'mobile' => '0455543960',
            'address' => '3 Redfern Street Ultimo QLD 2007',
            'role' => 'manager'
        ]);
        
    }
}
