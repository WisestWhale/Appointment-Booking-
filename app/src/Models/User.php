<?php
namespace App\Models;

class User
{
    public function __construct(
        public readonly int     $id,
        public readonly string  $email,
        public readonly string  $role,
        public readonly ?string $name,
        public readonly ?string $surname,
        public readonly ?string $dateOfBirth,

        // Never expose the hash publicly — kept private, no readonly shorthand
        private readonly string $passwordHash = '',
    ) {}

    public static function fromArray(array $d): self
    {
        return new self(
            id:           (int)($d['id'] ?? 0),
            email:        $d['email'] ?? '',
            role:         $d['role'] ?? 'client',
            name:         $d['name'] ?? null,
            surname:      $d['surname'] ?? null,
            dateOfBirth:  $d['date_of_birth'] ?? null,
            passwordHash: $d['password_hash'] ?? '',
        );
    }

    public function toArray(): array
    {
        return [
            'id'            => $this->id,
            'email'         => $this->email,
            'role'          => $this->role,
            'name'          => $this->name,
            'surname'       => $this->surname,
            'date_of_birth' => $this->dateOfBirth,
        ];
    }

    public function fullName(): string
    {
        return trim(($this->name ?? '') . ' ' . ($this->surname ?? ''));
    }

    public function verifyPassword(string $plaintext): bool
    {
        return password_verify($plaintext, $this->passwordHash);
    }

    public function isAdmin(): bool      { return $this->role === 'admin'; }
    public function isTechnician(): bool { return $this->role === 'technician'; }
    public function isClient(): bool     { return $this->role === 'client'; }
}
