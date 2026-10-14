<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\City;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        City::firstOrCreate(
            ['name' => 'Buenos Aires'],
            ['weather_url' => 'https://weather.now/ar/buenos-aires']

        );

        City::firstOrCreate(
            ['name' => 'New York'],
            ['weather_url' => 'https://weather.now/us/new-york-city']
            
        );
    }
}
