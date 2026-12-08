<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('gg_categories')->insert([
            ['name' => 'Conference'],
            ['name' => 'Workshop'],
            ['name' => 'Meetup'],
        ]);
    }
}
