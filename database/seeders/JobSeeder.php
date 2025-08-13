<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Client;
use App\Models\Job;
use App\Models\Address;

class JobSeeder extends Seeder
{
    public function run()
    {
        // Get clients dynamically
        $client1 = Client::where('name', 'C1')->first();
        $client2 = Client::where('name', 'C2')->first();

        // Get address dynamically
        $address1 = Address::where('client_id', $client1->id)->first();
        $address2 = Address::where('client_id', $client2->id)->first();
        
        Job::create([
            'job_no' => 'J001',
            'type' => 'electrical',
            'client_id' => $client1->id, // Dynamically assigned
            'employee_id' => 1, // Ensure user with ID 1 exists
            'work_address_id' => $address1->id,
            'status' => 'pending',
        ]);

        Job::create([
            'job_no' => 'J002',
            'type' => 'hardware',
            'client_id' => $client2->id, // Dynamically assigned
            'employee_id' => 1, // Ensure user with ID 2 exists
            'work_address_id' => $address2->id,
            'status' => 'completed',
        ]);
    }
}
