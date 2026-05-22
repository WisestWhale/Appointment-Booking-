<?php
namespace App\Repositories;

use App\Interfaces\UserRepositoryInterface;
use PDO;

class UserRepository implements UserRepositoryInterface
{
    public function __construct(private PDO $pdo) {}

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function findByIdForAdmin(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT id, name, surname, email, date_of_birth, role FROM users WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO users (name, surname, email, password_hash, date_of_birth, role)
            VALUES (:name, :surname, :email, :password_hash, :date_of_birth, :role)
        ");
        $stmt->execute([
            ':name'          => $data['name'],
            ':surname'       => $data['surname'],
            ':email'         => $data['email'],
            ':password_hash' => $data['password_hash'],
            ':date_of_birth' => $data['date_of_birth'],
            ':role'          => $data['role'],
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function updateProfile(int $id, array $data): void
    {
        $stmt = $this->pdo->prepare("
            UPDATE users
            SET name = :name,
                surname = :surname,
                email = :email,
                date_of_birth = :date_of_birth
            WHERE id = :id
        ");
        $stmt->execute([
            ':name'          => $data['name'],
            ':surname'       => $data['surname'],
            ':email'         => $data['email'],
            ':date_of_birth' => $data['date_of_birth'],
            ':id'            => $id,
        ]);
    }

    public function changePassword(int $id, string $passwordHash): void
    {
        $stmt = $this->pdo->prepare("UPDATE users SET password_hash = :ph WHERE id = :id");
        $stmt->execute([':ph' => $passwordHash, ':id' => $id]);
    }

    public function updateRole(int $id, string $role): void
    {
        $stmt = $this->pdo->prepare("UPDATE users SET role = :role WHERE id = :id");
        $stmt->execute([':role' => $role, ':id' => $id]);
    }

    public function getAll(): array
    {
        $stmt = $this->pdo->query("SELECT id, name, surname, email, date_of_birth, role FROM users ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }
}
