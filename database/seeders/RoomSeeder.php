<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('rooms')->insert([
            [
                'room_type' => 'Standard',
                'room_number' => '101',
                'price_weekday' => 300000,
                'price_weekend' => 400000,
            ], 
            [
                'room_type' => 'Deluxe',
                'room_number' => '201',
                'price_weekday' => 500000,
                'price_weekend' => 650000,
            ],
        ]);
        
    }

    
}
