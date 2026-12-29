<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WebsiteContentSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $this->call([
                ServiceSeeder::class,
                SliderSeeder::class,
                PackageSeeder::class,
                BlogSeeder::class,
                FrequentlyAskedQuestionSeeder::class,
            ]);
        });
    }
}
