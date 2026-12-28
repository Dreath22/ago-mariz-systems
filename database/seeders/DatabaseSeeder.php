<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed demo accounts, grocery store buyers, products, and dated batches.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@agomariz.test'],
            [
                'name' => 'Ago & Mariz Owner',
                'password' => 'password123',
                'role' => 'admin',
                'is_approved' => true,
            ],
        );

        $staffAccounts = [
            ['name' => 'Maria Santos', 'email' => 'staff@agomariz.test'],
            ['name' => 'Jose Reyes', 'email' => 'staff2@agomariz.test'],
        ];

        foreach ($staffAccounts as $staffData) {
            User::updateOrCreate(
                ['email' => $staffData['email']],
                [
                    'name' => $staffData['name'],
                    'password' => 'password123',
                    'role' => 'staff',
                    'is_approved' => true,
                ],
            );
        }

        $buyers = [
            [
                'name' => 'JM Dela Cruz',
                'business_name' => 'J&M Grocery Store',
                'email' => 'customer@agomariz.test',
                'phone' => '0917-555-0101',
                'address' => 'Poblacion, Dasmariñas, Cavite',
            ],
            [
                'name' => 'Nena Bautista',
                'business_name' => 'Aling Nena Sari-Sari Store',
                'email' => 'nena@agomariz.test',
                'phone' => '0917-555-0102',
                'address' => 'Salitran, Dasmariñas, Cavite',
            ],
            [
                'name' => 'Ramon Villanueva',
                'business_name' => 'Bayanihan Mini Mart',
                'email' => 'ramon@agomariz.test',
                'phone' => '0917-555-0103',
                'address' => 'Paliparan, Dasmariñas, Cavite',
            ],
        ];

        foreach ($buyers as $buyer) {
            User::updateOrCreate(
                ['email' => $buyer['email']],
                [
                    'name' => $buyer['name'],
                    'business_name' => $buyer['business_name'],
                    'phone' => $buyer['phone'],
                    'address' => $buyer['address'],
                    'password' => 'password123',
                    'role' => 'customer',
                    'is_approved' => true,
                ],
            );
        }

        $this->call(InventorySeeder::class);
    }
}
