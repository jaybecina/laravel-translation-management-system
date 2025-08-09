<?php

namespace App\Repositories;

use App\Models\Translation;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class TranslationRepository implements TranslationRepositoryInterface
{
    public function paginate(array $filters, int $perPage): LengthAwarePaginator
    {
        $query = Translation::query();
        if (!empty($filters['key'])) {
            $query->where('key', 'ILIKE', "%{$filters['key']}%");
        }
        if (!empty($filters['locale'])) {
            $query->where('locale', $filters['locale']);
        }
        if (!empty($filters['context'])) {
            $query->where('context', $filters['context']);
        }
        if (!empty($filters['content'])) {
            $query->where('value', 'ILIKE', "%{$filters['content']}%");
        }
        return $query->paginate($perPage);
    }
    public function create(array $data): Translation
    {
        return Translation::create($data);
    }

    public function update(Translation $translation, array $data): Translation
    {
        $translation->update($data);
        return $translation;
    }

    public function findById(int $id): ?Translation
    {
        return Translation::find($id);
    }

    public function findByKeyLocaleContext(string $key, string $locale, ?string $context = null): ?Translation
    {
        $query = Translation::where('key', $key)
            ->where('locale', $locale);
        if ($context !== null) {
            $query->where('context', $context);
        }
        return $query->first();
    }

    public function search(array $filters): Collection
    {
        $query = Translation::query();
        if (!empty($filters['key'])) {
            $query->where('key', 'ILIKE', "%{$filters['key']}%");
        }
        if (!empty($filters['locale'])) {
            $query->where('locale', $filters['locale']);
        }
        if (!empty($filters['context'])) {
            $query->where('context', $filters['context']);
        }
        if (!empty($filters['content'])) {
            $query->where('value', 'ILIKE', "%{$filters['content']}%");
        }
        return $query->get();
    }

    public function all(): Collection
    {
        return Translation::all();
    }

    public function delete(Translation $translation): bool
    {
        return $translation->delete();
    }
}
