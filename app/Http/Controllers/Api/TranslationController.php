<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController;
use App\Services\TranslationService;
use App\Models\Translation;
use App\Http\Resources\TranslationResource;
use App\Http\Requests\StoreTranslationRequest;
use App\Http\Requests\UpdateTranslationRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TranslationController extends BaseController
{
    protected TranslationService $service;

    public function __construct(TranslationService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['key', 'locale', 'context', 'content']);
        $perPage = (int) $request->query('per_page', 100); // default 100 per page
        $translations = $this->service->paginate($filters, $perPage);
        return $this->sendResponse([
            'data' => TranslationResource::collection($translations->items()),
            'current_page' => $translations->currentPage(),
            'last_page' => $translations->lastPage(),
            'per_page' => $translations->perPage(),
            'total' => $translations->total(),
            'first_page_url' => $translations->url(1),
            'last_page_url' => $translations->url($translations->lastPage()),
            'next_page_url' => $translations->nextPageUrl(),
            'prev_page_url' => $translations->previousPageUrl(),
            'path' => $translations->path(),
        ], 'Translations retrieved successfully.');
    }

    public function store(StoreTranslationRequest $request): JsonResponse
    {
        $translation = $this->service->create($request->validated());
        return $this->sendResponse(new TranslationResource($translation), 'Translation created successfully.');
    }    public function show($id): JsonResponse
    {
        $translation = $this->service->findById($id);
        if (!$translation) {
            return $this->sendError('Translation not found.');
        }
        return $this->sendResponse(new TranslationResource($translation), 'Translation retrieved successfully.');
    }

    public function update(UpdateTranslationRequest $request, $id): JsonResponse
    {
        $translation = $this->service->findById($id);
        if (!$translation) {
            return $this->sendError('Translation not found.');
        }
    $updated = $this->service->update($translation, $request->validated());
        return $this->sendResponse(new TranslationResource($updated), 'Translation updated successfully.');
    }

    public function destroy($id): JsonResponse
    {
        $translation = $this->service->findById($id);
        if (!$translation) {
            return $this->sendError('Translation not found.');
        }
        $this->service->delete($translation);
        return $this->sendResponse([], 'Translation deleted successfully.');
    }
}
