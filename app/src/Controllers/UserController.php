<?php
namespace App\Controllers;

use App\Database;
use App\Repositories\UserRepository;
use App\Services\AuthService;

class UserController
{
    private AuthService $auth;

    public function __construct()
    {
        $pdo        = Database::getConnection();
        $this->auth = new AuthService(new UserRepository($pdo));
    }

    private function requireLogin(): void
    {
        if (!isset($_SESSION['user']) || !is_array($_SESSION['user'])) {
            header('Location: /login');
            exit;
        }
    }

    public function profileForm(array $vars = []): void
    {
        $this->requireLogin();
        $user = $this->auth->findById((int)$_SESSION['user']['id']);
        if (!$user) {
            header('Location: /login');
            exit;
        }
        require __DIR__ . '/../../public/Views/Profile/index.php';
    }

    public function updateProfile(array $vars = []): void
    {
        $this->requireLogin();
        $id      = (int)$_SESSION['user']['id'];
        $name    = trim((string)($_POST['name'] ?? ''));
        $surname = trim((string)($_POST['surname'] ?? ''));
        $email   = strtolower(trim((string)($_POST['email'] ?? '')));
        $dob     = trim((string)($_POST['date_of_birth'] ?? ''));

        if ($name === '' || $surname === '' || $email === '' || $dob === '') {
            $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'All fields are required.'];
            header('Location: /profile');
            exit;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Invalid email address.'];
            header('Location: /profile');
            exit;
        }

        $ok = $this->auth->updateProfile($id, [
            'name'          => $name,
            'surname'       => $surname,
            'email'         => $email,
            'date_of_birth' => $dob,
        ]);

        if (!$ok) {
            $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'That email is already in use.'];
            header('Location: /profile');
            exit;
        }

        $_SESSION['user']['name']  = $name;
        $_SESSION['user']['email'] = $email;

        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Profile updated.'];
        header('Location: /profile');
        exit;
    }

    public function changePassword(array $vars = []): void
    {
        $this->requireLogin();
        $id      = (int)$_SESSION['user']['id'];
        $current = (string)($_POST['current_password'] ?? '');
        $new     = (string)($_POST['new_password'] ?? '');
        $confirm = (string)($_POST['confirm_password'] ?? '');

        if ($new !== $confirm) {
            $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Passwords do not match.'];
            header('Location: /profile');
            exit;
        }

        $result = $this->auth->changePassword($id, $current, $new);

        if ($result !== true) {
            $_SESSION['flash'] = ['type' => 'danger', 'msg' => $result];
            header('Location: /profile');
            exit;
        }

        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Password changed successfully.'];
        header('Location: /profile');
        exit;
    }

    public function registerForm(array $vars = []): void
    {
        require __DIR__ . '/../../public/Views/Users/create.php';
    }

    public function register(array $vars = []): void
    {
        $result = $this->auth->register([
            'name'          => $_POST['name'] ?? '',
            'surname'       => $_POST['surname'] ?? '',
            'email'         => $_POST['email'] ?? '',
            'date_of_birth' => $_POST['date_of_birth'] ?? '',
            'password'      => $_POST['password'] ?? '',
            'role'          => 'client',
        ]);

        if (is_string($result)) {
            http_response_code(400);
            echo $result;
            return;
        }

        $userId = $result;
        $email  = strtolower(trim((string)($_POST['email'] ?? '')));
        $name   = trim((string)($_POST['name'] ?? ''));

        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id'    => (int)$userId,
            'email' => $email,
            'role'  => 'client',
            'name'  => $name,
        ];

        header('Location: /login');
        exit;
    }
}
