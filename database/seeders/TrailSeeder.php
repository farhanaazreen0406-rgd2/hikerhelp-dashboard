<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Trail;

class TrailSeeder extends Seeder
{
    public function run(): void
    {
        Trail::insert([
            [
                'name' => 'Gunung Lambak',
                'district' => 'Kluang',
                'difficulty' => 'Easy',
                'length_km' => 3.30,
                'elevation_gain' => 440,
                'risk_factors' => 'Slippery trail during rain',
                'latitude' => 2.0310,
                'longitude' => 103.3170,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Gunung Pulai',
                'district' => 'Johor Bahru',
                'difficulty' => 'Moderate',
                'length_km' => 7.00,
                'elevation_gain' => 654,
                'risk_factors' => 'Steep sections',
                'latitude' => 1.5970,
                'longitude' => 103.5280,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Gunung Ledang',
                'district' => 'Tangkak',
                'difficulty' => 'Extreme',
                'length_km' => 13.00,
                'elevation_gain' => 1276,
                'risk_factors' => 'Rock climbing sections',
                'latitude' => 2.3700,
                'longitude' => 102.6080,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Gunung Belumut',
                'district' => 'Kluang',
                'difficulty' => 'Extreme',
                'length_km' => 12.00,
                'elevation_gain' => 1010,
                'risk_factors' => 'River crossings',
                'latitude' => 1.8970,
                'longitude' => 103.7300,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Gunung Arong',
                'district' => 'Mersing',
                'difficulty' => 'Easy',
                'length_km' => 5.80,
                'elevation_gain' => 240,
                'risk_factors' => 'Coastal weather changes',
                'latitude' => 2.6330,
                'longitude' => 103.8350,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Gunung Bekok',
                'district' => 'Segamat',
                'difficulty' => 'Moderate',
                'length_km' => 8.00,
                'elevation_gain' => 850,
                'risk_factors' => 'Dense forest trail',
                'latitude' => 2.6500,
                'longitude' => 103.1000,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Gunung Muntahak',
                'district' => 'Mersing',
                'difficulty' => 'Moderate',
                'length_km' => 7.50,
                'elevation_gain' => 634,
                'risk_factors' => 'Steep ascent',
                'latitude' => 2.4700,
                'longitude' => 103.6000,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Gunung Sumalayang',
                'district' => 'Mersing',
                'difficulty' => 'Moderate',
                'length_km' => 6.50,
                'elevation_gain' => 700,
                'risk_factors' => 'Slippery roots',
                'latitude' => 2.5200,
                'longitude' => 103.7000,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Gunung Panti Barat',
                'district' => 'Kota Tinggi',
                'difficulty' => 'Extreme',
                'length_km' => 11.00,
                'elevation_gain' => 600,
                'risk_factors' => 'Remote area',
                'latitude' => 1.8000,
                'longitude' => 104.1000,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Gunung Panti Tengah',
                'district' => 'Kota Tinggi',
                'difficulty' => 'Moderate',
                'length_km' => 9.00,
                'elevation_gain' => 500,
                'risk_factors' => 'Wildlife encounters',
                'latitude' => 1.8200,
                'longitude' => 104.1200,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}