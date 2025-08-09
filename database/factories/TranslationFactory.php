<?php

namespace Database\Factories;

use App\Models\Translation;
use Illuminate\Database\Eloquent\Factories\Factory;

class TranslationFactory extends Factory
{
    protected $model = Translation::class;

    public function definition()
    {
        return [
            // Guarantee unique keys for large datasets
            'key' => 'translation_key_' . $this->faker->unique()->numerify('########'),
            'value' => $this->faker->sentence(),
            'locale' => $this->faker->randomElement(['en', 'fr', 'de', 'es', 'it']),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
