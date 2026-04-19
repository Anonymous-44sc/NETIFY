<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\InternetPackage;

class InternetPackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        InternetPackage::create([
            'package_name' => 'Netify Basic',
            'speed_mbps'   => 20,
            'price'        => 150000,
            'description'  => 'Suitable for small households',
            'is_active'    => true
        ]);

        InternetPackage::create([
            'package_name' => 'Netify Pro',
            'speed_mbps'   => 50,
            'price'        => 300000,
            'description'  => 'Perfect for streaming and gaming',
            'is_active'    => true
        ]);
    }
}
