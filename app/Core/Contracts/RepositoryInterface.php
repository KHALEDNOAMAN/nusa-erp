<?php

namespace App\Core\Contracts;

interface RepositoryInterface
{
    public function all(array $columns = ['*']): mixed;

    public function paginate(int $perPage = 15, array $columns = ['*']): mixed;

    public function create(array $data): mixed;

    public function update(int|string $id, array $data): mixed;

    public function delete(int|string $id): bool;

    public function find(int|string $id, array $columns = ['*']): mixed;

    public function findOrFail(int|string $id, array $columns = ['*']): mixed;

    public function findBy(string $field, mixed $value, array $columns = ['*']): mixed;

    public function where(array $conditions, array $columns = ['*']): mixed;
}
