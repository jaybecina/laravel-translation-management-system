<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\TranslationService;
use App\Repositories\TranslationRepositoryInterface;
use App\Models\Translation;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class TranslationServiceTest extends TestCase
{
    private $mockRepo;
    private $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->mockRepo = $this->createMock(TranslationRepositoryInterface::class);
        $this->service = new TranslationService($this->mockRepo);
    }

    public function test_paginate_calls_repository()
    {
        $paginator = new LengthAwarePaginator(
            [new Translation()],
            1,
            10,
            1
        );

        $this->mockRepo->expects($this->once())
            ->method('paginate')
            ->with([], 10)
            ->willReturn($paginator);

        $result = $this->service->paginate([], 10);
        $this->assertInstanceOf(LengthAwarePaginator::class, $result);
    }

    public function test_create_calls_repository()
    {
        $translation = new Translation();
        $data = ['key' => 'test', 'locale' => 'en', 'value' => 'Test'];

        $this->mockRepo->expects($this->once())
            ->method('create')
            ->with($data)
            ->willReturn($translation);

        $result = $this->service->create($data);
        $this->assertInstanceOf(Translation::class, $result);
    }

    public function test_update_calls_repository()
    {
        $translation = new Translation();
        $data = ['value' => 'Updated'];
        $updated = new Translation();

        $this->mockRepo->expects($this->once())
            ->method('update')
            ->with($translation, $data)
            ->willReturn($updated);

        $result = $this->service->update($translation, $data);
        $this->assertInstanceOf(Translation::class, $result);
    }

    public function test_find_by_id_calls_repository()
    {
        $translation = new Translation();
        
        $this->mockRepo->expects($this->once())
            ->method('findById')
            ->with(1)
            ->willReturn($translation);

        $result = $this->service->findById(1);
        $this->assertInstanceOf(Translation::class, $result);
    }

    public function test_find_by_key_locale_context_calls_repository()
    {
        $translation = new Translation();
        
        $this->mockRepo->expects($this->once())
            ->method('findByKeyLocaleContext')
            ->with('test', 'en', 'context')
            ->willReturn($translation);

        $result = $this->service->findByKeyLocaleContext('test', 'en', 'context');
        $this->assertInstanceOf(Translation::class, $result);
    }

    public function test_search_calls_repository()
    {
        $collection = new Collection([new Translation()]);
        $searchParams = ['query' => 'test'];

        $this->mockRepo->expects($this->once())
            ->method('search')
            ->with($searchParams)
            ->willReturn($collection);

        $result = $this->service->search($searchParams);
        $this->assertInstanceOf(Collection::class, $result);
    }

    public function test_delete_calls_repository()
    {
        $translation = new Translation();
        
        $this->mockRepo->expects($this->once())
            ->method('delete')
            ->with($translation)
            ->willReturn(true);

        $result = $this->service->delete($translation);
        $this->assertTrue($result);
    }

    public function test_find_by_id_returns_null_when_not_found()
    {
        $this->mockRepo->expects($this->once())
            ->method('findById')
            ->with(999)
            ->willReturn(null);

        $result = $this->service->findById(999);
        $this->assertNull($result);
    }

    public function test_paginate_with_filters()
    {
        $filters = [
            'key' => 'test',
            'locale' => 'en',
            'context' => 'main'
        ];
        
        $paginator = new LengthAwarePaginator(
            [new Translation()],
            1,
            15,
            1
        );

        $this->mockRepo->expects($this->once())
            ->method('paginate')
            ->with($filters, 15)
            ->willReturn($paginator);

        $result = $this->service->paginate($filters, 15);
        $this->assertInstanceOf(LengthAwarePaginator::class, $result);
        $this->assertEquals(1, $result->currentPage());
        $this->assertEquals(15, $result->perPage());
    }

    public function test_find_by_key_locale_context_returns_null_when_not_found()
    {
        $this->mockRepo->expects($this->once())
            ->method('findByKeyLocaleContext')
            ->with('nonexistent', 'en', 'context')
            ->willReturn(null);

        $result = $this->service->findByKeyLocaleContext('nonexistent', 'en', 'context');
        $this->assertNull($result);
    }

    public function test_all_calls_repository()
    {
        $translations = new Collection([new Translation()]);

        $this->mockRepo->expects($this->once())
            ->method('all')
            ->willReturn($translations);

        $result = $this->service->all();
        $this->assertInstanceOf(Collection::class, $result);
        $this->assertCount(1, $result);
        $this->assertInstanceOf(Translation::class, $result->first());
    }
}
