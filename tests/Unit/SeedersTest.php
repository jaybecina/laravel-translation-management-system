<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\TranslationSeeder;
use App\Models\User;
use App\Models\Translation;

class SeedersTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_creates_default_users()
    {
        $seeder = new DatabaseSeeder();
        $seeder->run();

        $this->assertDatabaseHas('users', [
            'email' => 'admin@admin.com',
            'name' => 'Admin User'
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'user@user.com',
            'name' => 'Ordinary User'
        ]);

        // Verify passwords are hashed
        $adminUser = User::where('email', 'admin@admin.com')->first();
        $this->assertTrue(\Hash::check('adminpassword', $adminUser->password));

        $regularUser = User::where('email', 'user@user.com')->first();
        $this->assertTrue(\Hash::check('userpassword', $regularUser->password));
    }

    public function test_database_seeder_creates_translations()
    {
        $seeder = new DatabaseSeeder();
        $seeder->run();

        $this->assertEquals(1000, Translation::count());
    }

    public function test_translation_seeder_respects_env_count()
    {
        // Test with a smaller number for faster tests
        $testCount = 10;
        $previousCount = env('TRANSLATION_SEED_COUNT');
        
        \putenv("TRANSLATION_SEED_COUNT={$testCount}");
        
        $seeder = new TranslationSeeder();
        $seeder->run();

        $this->assertEquals($testCount, Translation::count());
        
        // Restore previous env value if it existed
        if ($previousCount !== false) {
            \putenv("TRANSLATION_SEED_COUNT={$previousCount}");
        }
    }

    public function test_translation_seeder_uses_default_count()
    {
        // Remove env variable to test default value
        $previousCount = env('TRANSLATION_SEED_COUNT');
        \putenv("TRANSLATION_SEED_COUNT");
        
        $seeder = new TranslationSeeder();
        $seeder->run();

        $this->assertEquals(100000, Translation::count());
        
        // Restore previous env value if it existed
        if ($previousCount !== false) {
            \putenv("TRANSLATION_SEED_COUNT={$previousCount}");
        }
    }
}
