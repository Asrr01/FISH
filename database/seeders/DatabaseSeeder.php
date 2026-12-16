<?php

namespace Database\Seeders;

use App\Models\Device;
use App\Models\SparePart;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'full_name' => 'F.I.S.H. Admin',
                'email'     => 'admin@fish.test',
                'password'  => Hash::make('password'),
                'role'      => 'admin',
            ]
        );

        User::firstOrCreate(
            ['username' => 'tech1'],
            [
                'full_name' => 'Alex Rivera',
                'email'     => 'tech1@fish.test',
                'password'  => Hash::make('password'),
                'role'      => 'technician',
            ]
        );

        $parts = [
            ['name' => 'Cat6 Ethernet Cable (2m)', 'category' => 'Cables', 'quantity' => 12, 'low_stock_threshold' => 3],
            ['name' => 'DDR4 16GB RAM Stick', 'category' => 'Memory', 'quantity' => 2, 'low_stock_threshold' => 3],
            ['name' => 'NVMe SSD 500GB', 'category' => 'Storage', 'quantity' => 5, 'low_stock_threshold' => 2],
            ['name' => 'Gaming Mouse (USB)', 'category' => 'Peripherals', 'quantity' => 0, 'low_stock_threshold' => 3],
        ];

        foreach ($parts as $part) {
            SparePart::firstOrCreate(
                ['name' => $part['name']],
                $part
            );
        }

        Device::firstOrCreate(
            ['nfc_tag_uid' => '33844FCEE87BC1'],
            [
                'asset_tag'      => 'PC-01',
                'device_type'    => 'Desktop',
                'location'       => 'Main Floor — Row A',
                'nfc_status'     => 'written',
                'status'         => 'operational',
                'specifications' => [
                    'cpu' => 'Intel Core i5-12400F',
                    'ram' => '16GB DDR4',
                    'gpu' => 'RTX 3060 12GB',
                    'os'  => 'Windows 11 Pro',
                ],
            ]
        );
    }
}