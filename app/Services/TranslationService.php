<?php

namespace App\Services;

use App\Repositories\TranslationRepositoryInterface;
use App\Models\Translation;
use Illuminate\Database\Eloquent\Collection;
class TranslationService
{
    public function paginate(array $filters, int $perPage)
    {
        return $this->repository->paginate($filters, $perPage);
    }
    protected TranslationRepositoryInterface $repository;

    public function __construct(TranslationRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function create(array $data): Translation
    {
        // Add business logic/validation if needed
        return $this->repository->create($data);
    }

    public function update(Translation $translation, array $data): Translation
    {
        return $this->repository->update($translation, $data);
    }

    public function findById(int $id): ?Translation
    {
        return $this->repository->findById($id);
    }

    public function findByKeyLocaleContext(string $key, string $locale, ?string $context = null): ?Translation
    {
        return $this->repository->findByKeyLocaleContext($key, $locale, $context);
    }

    public function search(array $filters): Collection
    {
        return $this->repository->search($filters);
    }

    public function all(): Collection
    {
        return $this->repository->all();
    }

    public function delete(Translation $translation): bool
    {
        return $this->repository->delete($translation);
    }
}
