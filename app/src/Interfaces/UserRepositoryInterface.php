<?php
namespace App\Interfaces;

interface UserRepositoryInterface
{
    public function findById(int $id): ?array;
    public function findByEmail(string $email): ?array;
    public function create(array $data): int;
    public function updateProfile(int $id, array $data): void;
    public function changePassword(int $id, string $passwordHash): void;
    public function updateRole(int $id, string $role): void;
    public function getAll(): array;
    public function findByIdForAdmin(int $id): ?array;
}
