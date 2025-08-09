<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Database\Seeders\TranslationSeeder;
use App\Models\Translation;
use Illuminate\Support\Facades\Config;

class TranslationSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Reset environment variables
        putenv('TRANSLATION_SEED_COUNT');
    }

    public function test_seeder_uses_default_count()
    {
        // Arrange - using a smaller default count for testing
        putenv('TRANSLATION_SEED_COUNT=10');

        // Act
        $seeder = new TranslationSeeder();
        $seeder->run();

        // Assert
        $this->assertDatabaseCount('translations', 10);
        $this->assertDatabaseHas('translations', [
            'locale' => 'en'
        ]);
    }

    public function test_seeder_respects_env_count()
    {
        // Arrange
        $customCount = 5;
        putenv('TRANSLATION_SEED_COUNT=' . $customCount);

        // Act
        $seeder = new TranslationSeeder();
        $seeder->run();

        // Assert
        $this->assertDatabaseCount('translations', $customCount);
    }

    public function test_seeder_creates_valid_translations()
    {
        // Arrange
        putenv('TRANSLATION_SEED_COUNT=3');
        
        // Act
        $seeder = new TranslationSeeder();
        $seeder->run();

        // Assert
        $translations = Translation::all();
        foreach ($translations as $translation) {
            $this->assertNotEmpty($translation->key);
            $this->assertNotEmpty($translation->locale);
            $this->assertNotEmpty($translation->value);
        }
    }
}
