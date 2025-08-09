<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Repositories\TranslationRepository;
use App\Models\Translation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class TranslationRepositoryTest extends TestCase
{
    use RefreshDatabase;

    private TranslationRepository $repository;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = new TranslationRepository();
    }

    public function test_paginate_returns_paginator()
    {
        Translation::factory()->count(15)->create();
        $result = $this->repository->paginate([], 10);
        $this->assertInstanceOf(LengthAwarePaginator::class, $result);
        $this->assertEquals(10, $result->perPage());
    }

    public function test_paginate_with_filters()
    {
        Translation::factory()->create([
            'key' => 'test_key',
            'locale' => 'en',
            'context' => 'test',
            'value' => 'test content'
        ]);

        Translation::factory()->create([
            'key' => 'other_key',
            'locale' => 'fr',
            'context' => 'other',
            'value' => 'other content'
        ]);

        $filters = [
            'key' => 'test',
            'locale' => 'en',
            'context' => 'test',
            'content' => 'test'
        ];

        $result = $this->repository->paginate($filters, 10);
        $this->assertEquals(1, $result->total());
        $this->assertEquals('test_key', $result->items()[0]->key);
    }

    public function test_create_translation()
    {
        $data = [
            'key' => 'test_key',
            'locale' => 'en',
            'value' => 'Test Value',
            'context' => 'test'
        ];

        $translation = $this->repository->create($data);
        $this->assertInstanceOf(Translation::class, $translation);
        $this->assertEquals('test_key', $translation->key);
        $this->assertDatabaseHas('translations', $data);
    }

    public function test_update_translation()
    {
        $translation = Translation::factory()->create();
        $data = ['value' => 'Updated Value'];

        $updated = $this->repository->update($translation, $data);
        $this->assertEquals('Updated Value', $updated->value);
        $this->assertDatabaseHas('translations', ['id' => $translation->id, 'value' => 'Updated Value']);
    }

    public function test_find_by_id()
    {
        $translation = Translation::factory()->create();
        $found = $this->repository->findById($translation->id);
        $this->assertEquals($translation->id, $found->id);
    }

    public function test_find_by_key_locale_context()
    {
        $translation = Translation::factory()->create([
            'key' => 'test_key',
            'locale' => 'en',
            'context' => 'test'
        ]);

        $found = $this->repository->findByKeyLocaleContext('test_key', 'en', 'test');
        $this->assertEquals($translation->id, $found->id);

        // Test without context
        $found = $this->repository->findByKeyLocaleContext('test_key', 'en');
        $this->assertEquals($translation->id, $found->id);
    }

    public function test_search()
    {
        Translation::factory()->create([
            'key' => 'test_key',
            'locale' => 'en',
            'context' => 'test',
            'value' => 'test content'
        ]);

        Translation::factory()->create([
            'key' => 'other_key',
            'locale' => 'fr',
            'context' => 'other',
            'value' => 'other content'
        ]);

        $filters = [
            'key' => 'test',
            'locale' => 'en',
            'context' => 'test',
            'content' => 'test'
        ];

        $results = $this->repository->search($filters);
        $this->assertInstanceOf(Collection::class, $results);
        $this->assertEquals(1, $results->count());
        $this->assertEquals('test_key', $results->first()->key);
    }

    public function test_all()
    {
        Translation::factory()->count(3)->create();
        $results = $this->repository->all();
        $this->assertInstanceOf(Collection::class, $results);
        $this->assertEquals(3, $results->count());
    }

    public function test_delete()
    {
        $translation = Translation::factory()->create();
        $result = $this->repository->delete($translation);
        $this->assertTrue($result);
        $this->assertDatabaseMissing('translations', ['id' => $translation->id]);
    }
}
