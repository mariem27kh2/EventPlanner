<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        // Assume categories already exist (ids 1,2,3)
        DB::table('gg_events')->insert([
            [
                'title' => 'Laravel Conference 2027',
                'description' => 'Annual Laravel conference for developers.',
                'date' => Carbon::now()->addDays(30),
                'price' => 99.99,
                'location' => 'Paris',
                'max_participants' => 200,
                'image' => null,
                'category_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Vue.js Workshop',
                'description' => 'Hands‑on workshop covering Vue 3 basics.',
                'date' => Carbon::now()->addDays(45),
                'price' => 49.00,
                'location' => 'Lyon',
                'max_participants' => 50,
                'image' => null,
                'category_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Tech Meetup',
                'description' => 'Monthly meetup for local developers.',
                'date' => Carbon::now()->addDays(10),
                'price' => 0.00,
                'location' => 'Nice',
                'max_participants' => 30,
                'image' => null,
                'category_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
