<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Address;
use App\Models\Client;

class AddressesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $client1 = Client::where('name', 'C1')->first();
        $client2 = Client::where('name', 'C2')->first();

        Address::create([
            'client_id' => $client1->id,
            'name' => 'Office Address',
            'address' => '29-31 Lexington Dr'
        ]);

        Address::create([
            'client_id' => $client2->id,
            'name' => 'Office Address',
            'address' => '22 Old Gayndah Road'
        ]);
    }
}
