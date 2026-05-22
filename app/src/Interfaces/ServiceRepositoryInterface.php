<?php
namespace App\Interfaces;

interface ServiceRepositoryInterface
{
    public function getAll(): array;
    public function getActive(): array;
    public function findById(int $id): ?array;
    public function create(array $data): void;
    public function update(int $id, array $data): void;
    public function toggle(int $id): void;
}
