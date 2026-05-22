<?php
namespace App\Controllers;

use App\Database;
use App\Repositories\UserRepository;
use App\Services\AuthService;

class AuthController
{
    private AuthService $auth;

    public function __construct()
    {
        $pdo        = Database::getConnection();
        $this->auth = new AuthService(new UserRepository($pdo));
    }

    public function loginForm(array $vars = []): void
    {
        require __DIR__ . '/../../public/Views/Auth/login.php';
    }

    public function login(array $vars = []): void
    {
        $email    = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            http_response_code(400);
            echo "Missing fields.";
            return;
        }

        $user = $this->auth->login($email, $password);

        if (!$user) {
            http_response_code(401);
            echo "Invalid credentials.";
            return;
        }

        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id'    => (int)$user['id'],
            'email' => $user['email'],
            'role'  => $user['role'] ?? 'client',
            'name'  => $user['name'] ?? '',
        ];

        header('Location: /dashboard');
        exit;
    }

    public function logout(array $vars = []): void
    {
        $_SESSION = [];

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        session_destroy();

        header('Location: /login');
        exit;
    }
}
