<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Client;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        Client::truncate();

        $clients = [
            ['name' => 'Industrial Automation Partner 1', 'logo' => '/images/logo/logo-1.png', 'website' => '#', 'sort_order' => 1],
            ['name' => 'Heavy Engineering Group 2', 'logo' => '/images/logo/logo-2.png', 'website' => '#', 'sort_order' => 2],
            ['name' => 'Process Infrastructure Ltd 3', 'logo' => '/images/logo/logo-3.jpg', 'website' => '#', 'sort_order' => 3],
            ['name' => 'Global Logistics & Access 4', 'logo' => '/images/logo/logo-4.png', 'website' => '#', 'sort_order' => 4],
            ['name' => 'Precision Fabrication Corp 5', 'logo' => '/images/logo/logo-5.png', 'website' => '#', 'sort_order' => 5],
            ['name' => 'Industrial Safety Systems 6', 'logo' => '/images/logo/logo-6.png', 'website' => '#', 'sort_order' => 6],
        ];

        foreach ($clients as $c) {
            Client::create(array_merge($c, ['is_active' => true]));
        }
    }
}
