<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Database\Seeders\DatabaseSeeder;
use App\Models\User;
use App\Models\Translation;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_runs_all_seeders()
    {
        // Act
        $seeder = new DatabaseSeeder();
        $seeder->run();

        // Assert
        // Check if translations were seeded
        $this->assertGreaterThan(0, Translation::count());

        // If you have other seeders, test their results here as well
        // Example: $this->assertGreaterThan(0, User::count());
    }

    public function test_database_seeder_runs_in_test_environment()
    {
        // Act
        $this->seed(); // This is another way to run the DatabaseSeeder

        // Assert
        $this->assertGreaterThan(0, Translation::count());
    }
}
