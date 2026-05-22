<?php
namespace App\Services;

use App\Interfaces\ServiceRepositoryInterface;

class ServiceService
{
    public function __construct(private ServiceRepositoryInterface $repo) {}

    public function getAll(): array
    {
        return $this->repo->getAll();
    }

    public function getActive(): array
    {
        return $this->repo->getActive();
    }

    public function findById(int $id): ?array
    {
        return $this->repo->findById($id);
    }

    public function create(array $data): void
    {
        $this->repo->create($data);
    }

    public function update(int $id, array $data): void
    {
        $this->repo->update($id, $data);
    }

    public function toggle(int $id): void
    {
        $this->repo->toggle($id);
    }
}
