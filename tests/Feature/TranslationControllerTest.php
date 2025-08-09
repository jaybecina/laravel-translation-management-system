<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TranslationControllerTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsUser()
    {
        $user = \App\Models\User::factory()->create();
        $this->actingAs($user, 'sanctum');
        return $user;
    }

    public function test_index_returns_translations()
    {
        $this->actingAsUser();
        \App\Models\Translation::factory()->count(3)->create();
        $response = $this->getJson('/api/translations');
        $response->assertStatus(200)
            ->assertJsonStructure(['data']);
    }

    public function test_store_creates_translation()
    {
        $this->actingAsUser();
        $data = [
            'key' => 'greeting',
            'value' => 'Hello',
            'locale' => 'en',
        ];
        $response = $this->postJson('/api/translations', $data);
        $response->assertStatus(200)
            ->assertJsonStructure(['data']);
        $this->assertDatabaseHas('translations', $data);
    }

    public function test_store_validation_error()
    {
        $this->actingAsUser();
        $response = $this->postJson('/api/translations', []);
        $response->assertStatus(422)
            ->assertJsonStructure(['message', 'errors']);
    }

    public function test_show_returns_translation()
    {
        $this->actingAsUser();
        $translation = \App\Models\Translation::factory()->create();
        $response = $this->getJson('/api/translations/' . $translation->id);
        $response->assertStatus(200)
            ->assertJsonStructure(['data']);
    }

    public function test_update_modifies_translation()
    {
        $this->actingAsUser();
        $translation = \App\Models\Translation::factory()->create();
        $data = [
            'key' => 'farewell',
            'value' => 'Goodbye',
            'locale' => 'en',
        ];
        $response = $this->putJson('/api/translations/' . $translation->id, $data);
        $response->assertStatus(200)
            ->assertJsonStructure(['data']);
        $this->assertDatabaseHas('translations', $data);
    }

    public function test_destroy_deletes_translation()
    {
        $this->actingAsUser();
        $translation = \App\Models\Translation::factory()->create();
        $response = $this->deleteJson('/api/translations/' . $translation->id);
        $response->assertStatus(200)
            ->assertJsonStructure(['message']);
        $this->assertDatabaseMissing('translations', ['id' => $translation->id]);
    }

    public function test_show_returns_error_when_translation_not_found()
    {
        $this->actingAsUser();
        $response = $this->getJson('/api/translations/999999');
        $response->assertStatus(404)
            ->assertJson(['success' => false, 'message' => 'Translation not found.']);
    }

    public function test_update_returns_error_when_translation_not_found()
    {
        $this->actingAsUser();
        $data = ['value' => 'Updated Value'];
        $response = $this->putJson('/api/translations/999999', $data);
        $response->assertStatus(404)
            ->assertJson(['success' => false, 'message' => 'Translation not found.']);
    }

    public function test_destroy_returns_error_when_translation_not_found()
    {
        $this->actingAsUser();
        $response = $this->deleteJson('/api/translations/999999');
        $response->assertStatus(404)
            ->assertJson(['success' => false, 'message' => 'Translation not found.']);
    }

    public function test_index_with_filters_and_pagination()
    {
        $this->actingAsUser();
        
        // Create test translations
        $translation1 = \App\Models\Translation::factory()->create([
            'key' => 'test_key_1',
            'locale' => 'en',
            'context' => 'test_context',
            'value' => 'Test Content 1'
        ]);
        
        $translation2 = \App\Models\Translation::factory()->create([
            'key' => 'test_key_2',
            'locale' => 'fr',
            'context' => 'test_context',
            'value' => 'Test Content 2'
        ]);

        // Test pagination
        $response = $this->getJson('/api/translations?per_page=1');
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'data',
                    'current_page',
                    'last_page',
                    'per_page',
                    'total',
                    'first_page_url',
                    'last_page_url',
                    'next_page_url',
                    'prev_page_url',
                    'path'
                ],
                'message'
            ])
            ->assertJson([
                'success' => true,
                'data' => [
                    'current_page' => 1,
                    'per_page' => 1,
                    'total' => 2
                ]
            ]);

        // Test with multiple filters
        $response = $this->getJson('/api/translations?key=test_key_1&locale=en&context=test_context');
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'data' => [
                        '*' => [
                            'key',
                            'locale',
                            'context'
                        ]
                    ]
                ]
            ])
            ->assertJson([
                'success' => true,
                'data' => [
                    'data' => [
                        [
                            'key' => 'test_key_1',
                            'locale' => 'en',
                            'context' => 'test_context'
                        ]
                    ]
                ]
            ]);
    }

    public function test_update_validation_error()
    {
        $this->actingAsUser();
        $translation = \App\Models\Translation::factory()->create();
        $response = $this->putJson('/api/translations/' . $translation->id, [
            'locale' => '' // Invalid empty locale
        ]);
        
        $response->assertStatus(422)
            ->assertJsonStructure(['message', 'errors']);
    }

    public function test_unauthorized_access()
    {
        // Test without authentication
        $response = $this->getJson('/api/translations');
        $response->assertStatus(401);

        $response = $this->postJson('/api/translations', [
            'key' => 'test',
            'value' => 'test',
            'locale' => 'en'
        ]);
        $response->assertStatus(401);

        // Test other endpoints
        $translation = \App\Models\Translation::factory()->create();
        
        $response = $this->getJson('/api/translations/' . $translation->id);
        $response->assertStatus(401);
        
        $response = $this->putJson('/api/translations/' . $translation->id, ['value' => 'updated']);
        $response->assertStatus(401);
        
        $response = $this->deleteJson('/api/translations/' . $translation->id);
        $response->assertStatus(401);
    }
}
