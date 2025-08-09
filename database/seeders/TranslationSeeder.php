<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Translation;

class TranslationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $count = (int) env('TRANSLATION_SEED_COUNT', 100000);
        \Log::info("Seeding $count translations...");
        Translation::factory()->count($count)->create();
    }
}
