<?php
namespace App\Services;

use App\Interfaces\UserRepositoryInterface;

class AuthService
{
    public function __construct(private UserRepositoryInterface $repo) {}

    public function login(string $email, string $password): ?array
    {
        $user = $this->repo->findByEmail($email);
        if (!$user || empty($user['password_hash']) || !password_verify($password, $user['password_hash'])) {
            return null;
        }
        return $user;
    }

    public function register(array $data): int|string
    {
        $name        = trim($data['name'] ?? '');
        $surname     = trim($data['surname'] ?? '');
        $email       = strtolower(trim($data['email'] ?? ''));
        $dateOfBirth = trim($data['date_of_birth'] ?? '');
        $password    = $data['password'] ?? '';
        $role        = $data['role'] ?? 'client';

        if ($name === '' || $surname === '' || $email === '' || $dateOfBirth === '' || $password === '') {
            return 'All fields are required.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return 'Invalid email address.';
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateOfBirth)) {
            return 'Invalid date of birth.';
        }
        if (strlen($password) < 4) {
            return 'Password must be at least 4 characters.';
        }
        if ($this->repo->findByEmail($email)) {
            return 'Email already registered.';
        }

        return $this->repo->create([
            'name'          => $name,
            'surname'       => $surname,
            'email'         => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'date_of_birth' => $dateOfBirth,
            'role'          => $role,
        ]);
    }

    public function updateProfile(int $userId, array $data): bool
    {
        $existing = $this->repo->findByEmail($data['email'] ?? '');
        if ($existing && (int)$existing['id'] !== $userId) {
            return false;
        }
        $this->repo->updateProfile($userId, $data);
        return true;
    }

    public function changePassword(int $userId, string $current, string $new): bool|string
    {
        $user = $this->repo->findById($userId);
        if (!$user || !password_verify($current, $user['password_hash'])) {
            return 'Current password is incorrect.';
        }
        if (strlen($new) < 4) {
            return 'New password must be at least 4 characters.';
        }
        $this->repo->changePassword($userId, password_hash($new, PASSWORD_DEFAULT));
        return true;
    }

    public function findById(int $id): ?array
    {
        return $this->repo->findById($id);
    }

    public function findByEmail(string $email): ?array
    {
        return $this->repo->findByEmail($email);
    }

    public function getAllUsers(): array
    {
        return $this->repo->getAll();
    }

    public function updateRole(int $id, string $role): void
    {
        $this->repo->updateRole($id, $role);
    }

    public function updateProfileAdmin(int $id, array $data): void
    {
        $this->repo->updateProfile($id, $data);
    }

    public function setPassword(int $id, string $plainPassword): void
    {
        $this->repo->changePassword($id, password_hash($plainPassword, PASSWORD_DEFAULT));
    }
}
