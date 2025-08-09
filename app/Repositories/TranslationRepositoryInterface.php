<?php

namespace App\Repositories;

use App\Models\Translation;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface TranslationRepositoryInterface
{
    public function paginate(array $filters, int $perPage): LengthAwarePaginator;
    public function create(array $data): Translation;
    public function update(Translation $translation, array $data): Translation;
    public function findById(int $id): ?Translation;
    public function findByKeyLocaleContext(string $key, string $locale, ?string $context = null): ?Translation;
    public function search(array $filters): Collection;
    public function all(): Collection;
    public function delete(Translation $translation): bool;
}
