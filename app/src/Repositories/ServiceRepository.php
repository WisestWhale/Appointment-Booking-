<?php
namespace App\Repositories;

use App\Interfaces\ServiceRepositoryInterface;
use PDO;

class ServiceRepository implements ServiceRepositoryInterface
{
    public function __construct(private PDO $pdo) {}

    public function getAll(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM services ORDER BY name");
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function getActive(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM services WHERE active = 1 ORDER BY name");
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM services WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function create(array $data): void
    {
        $stmt = $this->pdo->prepare("INSERT INTO services (name, description, estimated_minutes, active) VALUES (:n, :d, :e, 1)");
        $stmt->execute([
            ':n' => $data['name'],
            ':d' => $data['description'],
            ':e' => $data['estimated_minutes'] ?: null,
        ]);
    }

    public function update(int $id, array $data): void
    {
        $stmt = $this->pdo->prepare("UPDATE services SET name = :n, description = :d, estimated_minutes = :e WHERE id = :id");
        $stmt->execute([
            ':n'  => $data['name'],
            ':d'  => $data['description'],
            ':e'  => $data['estimated_minutes'] ?: null,
            ':id' => $id,
        ]);
    }

    public function toggle(int $id): void
    {
        $stmt = $this->pdo->prepare("UPDATE services SET active = NOT active WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }
}
