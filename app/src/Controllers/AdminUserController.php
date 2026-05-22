<?php
namespace App\Controllers;

use App\Database;
use App\Repositories\UserRepository;
use App\Services\AuthService;

class AdminUserController
{
    private AuthService $auth;

    public function __construct()
    {
        $pdo        = Database::getConnection();
        $this->auth = new AuthService(new UserRepository($pdo));
    }

    private function requireAdmin(): void
    {
        if (!isset($_SESSION['user']) || !is_array($_SESSION['user'])) {
            header('Location: /login');
            exit;
        }

        if (($_SESSION['user']['role'] ?? 'client') !== 'admin') {
            http_response_code(403);
            echo "Forbidden";
            exit;
        }
    }

    public function index(array $vars = []): void
    {
        $this->requireAdmin();
        $users = $this->auth->getAllUsers();
        require __DIR__ . '/../../public/Views/Admin/users.php';
    }

    public function createForm(array $vars = []): void
    {
        $this->requireAdmin();
        $mode = 'admin_create';
        $user = null;
        require __DIR__ . '/../../public/Views/Users/create.php';
    }

    public function create(array $vars = []): void
    {
        $this->requireAdmin();

        $name        = trim((string)($_POST['name'] ?? ''));
        $surname     = trim((string)($_POST['surname'] ?? ''));
        $email       = strtolower(trim((string)($_POST['email'] ?? '')));
        $dateOfBirth = trim((string)($_POST['date_of_birth'] ?? ''));
        $password    = (string)($_POST['password'] ?? '');
        $role        = trim((string)($_POST['role'] ?? 'client'));

        if ($name === '' || $surname === '' || $email === '' || $dateOfBirth === '' || $password === '') {
            http_response_code(400);
            echo 'All fields are required.';
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo 'Invalid email address.';
            return;
        }

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateOfBirth)) {
            http_response_code(400);
            echo 'Invalid date of birth.';
            return;
        }

        if (strlen($password) < 4) {
            http_response_code(400);
            echo 'Password must be at least 4 characters.';
            return;
        }

        $allowed = ['client', 'technician', 'admin'];
        if (!in_array($role, $allowed, true)) {
            http_response_code(400);
            echo 'Invalid role.';
            return;
        }

        if ($this->auth->findByEmail($email)) {
            http_response_code(400);
            echo 'Email already registered.';
            return;
        }

        $this->auth->register([
            'name'          => $name,
            'surname'       => $surname,
            'email'         => $email,
            'password'      => $password,
            'date_of_birth' => $dateOfBirth,
            'role'          => $role,
        ]);

        header('Location: /admin/users');
        exit;
    }

    public function show(array $vars = []): void
    {
        $this->requireAdmin();

        $id   = (int)($vars['id'] ?? 0);
        $user = $this->auth->findById($id);

        if (!$user) {
            http_response_code(404);
            echo "User not found";
            return;
        }

        $mode = 'admin_edit';
        require __DIR__ . '/../../public/Views/Users/edit.php';
    }

    public function update(array $vars = []): void
    {
        $this->requireAdmin();

        $id       = (int)($vars['id'] ?? 0);
        $existing = $this->auth->findById($id);

        if (!$existing) {
            http_response_code(404);
            echo "User not found";
            return;
        }

        $name        = trim((string)($_POST['name'] ?? ''));
        $surname     = trim((string)($_POST['surname'] ?? ''));
        $email       = strtolower(trim((string)($_POST['email'] ?? '')));
        $dateOfBirth = trim((string)($_POST['date_of_birth'] ?? ''));
        $role        = trim((string)($_POST['role'] ?? ($existing['role'] ?? 'client')));
        $newPassword = trim((string)($_POST['new_password'] ?? ''));

        if ($name === '' || $surname === '' || $email === '' || $dateOfBirth === '') {
            http_response_code(400);
            echo "All fields are required.";
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo "Invalid email.";
            return;
        }

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateOfBirth)) {
            http_response_code(400);
            echo "Invalid date of birth.";
            return;
        }

        $allowed = ['client', 'technician', 'admin'];
        if (!in_array($role, $allowed, true)) {
            http_response_code(400);
            echo "Invalid role.";
            return;
        }

        $currentAdminId = (int)($_SESSION['user']['id'] ?? 0);
        if ($id === $currentAdminId && $role !== 'admin') {
            http_response_code(400);
            echo "You cannot remove your own admin role";
            return;
        }

        $emailOwner = $this->auth->findByEmail($email);
        if ($emailOwner && (int)$emailOwner['id'] !== $id) {
            http_response_code(400);
            echo "Email already used by another user.";
            return;
        }

        $this->auth->updateProfileAdmin($id, [
            'name'          => $name,
            'surname'       => $surname,
            'email'         => $email,
            'date_of_birth' => $dateOfBirth,
        ]);

        $this->auth->updateRole($id, $role);

        if ($newPassword !== '') {
            if (strlen($newPassword) < 4) {
                http_response_code(400);
                echo "New password must be at least 4 characters.";
                return;
            }
            $this->auth->setPassword($id, $newPassword);
        }

        header('Location: /admin/users/' . $id);
        exit;
    }

    public function updateRole(array $vars = []): void
    {
        $this->requireAdmin();

        $id   = (int)($vars['id'] ?? 0);
        $role = trim((string)($_POST['role'] ?? ''));

        if ($id <= 0) {
            http_response_code(400);
            echo "Invalid user";
            return;
        }

        $allowed = ['client', 'technician', 'admin'];
        if (!in_array($role, $allowed, true)) {
            http_response_code(400);
            echo "Invalid role";
            return;
        }

        $currentAdminId = (int)($_SESSION['user']['id'] ?? 0);
        if ($id === $currentAdminId && $role !== 'admin') {
            http_response_code(400);
            echo "You cannot remove your own admin role";
            return;
        }

        $this->auth->updateRole($id, $role);

        header('Location: /admin/users');
        exit;
    }
}
