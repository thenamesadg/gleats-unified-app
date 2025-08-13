<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Client;

class ClientSeeder extends Seeder
{
    public function run()
    {
        Client::create([
            'type' => 'individual',
            'name' => 'C1',
            'email' => 'john@example.com',
            'phone' => '1234567890',
            'mobile' => '0987654321',
            'postal_address' => '123 Client St'
        ]);

        Client::create([
            'type' => 'company',
            'name' => 'C2',
            'email' => 'info@abccorp.com',
            'phone' => '9876543210',
            'mobile' => '0123456789',
            'postal_address' => '456 Corporation Ave'
        ]);
    }
}
