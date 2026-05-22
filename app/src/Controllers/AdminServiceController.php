<?php
namespace App\Controllers;

use App\Database;
use App\Repositories\ServiceRepository;
use App\Services\ServiceService;

class AdminServiceController
{
    private ServiceService $services;

    public function __construct()
    {
        $pdo            = Database::getConnection();
        $this->services = new ServiceService(new ServiceRepository($pdo));
    }

    private function requireAdmin(): void
    {
        if (!isset($_SESSION['user']) || !is_array($_SESSION['user'])) {
            header('Location: /login');
            exit;
        }
        if (($_SESSION['user']['role'] ?? '') !== 'admin') {
            http_response_code(403);
            echo 'Forbidden';
            exit;
        }
    }

    public function index(array $vars = []): void
    {
        $this->requireAdmin();
        $services = $this->services->getAll();
        require __DIR__ . '/../../public/Views/Admin/services.php';
    }

    public function create(array $vars = []): void
    {
        $this->requireAdmin();

        $name    = trim((string)($_POST['name'] ?? ''));
        $desc    = trim((string)($_POST['description'] ?? ''));
        $minutes = (int)($_POST['estimated_minutes'] ?? 0);

        if ($name === '') {
            $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Service name is required.'];
            header('Location: /admin/services');
            exit;
        }

        $this->services->create(['name' => $name, 'description' => $desc, 'estimated_minutes' => $minutes ?: null]);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => "Service \"{$name}\" created."];
        header('Location: /admin/services');
        exit;
    }

    public function update(array $vars = []): void
    {
        $this->requireAdmin();

        $id      = (int)($vars['id'] ?? 0);
        $name    = trim((string)($_POST['name'] ?? ''));
        $desc    = trim((string)($_POST['description'] ?? ''));
        $minutes = (int)($_POST['estimated_minutes'] ?? 0);

        if ($id <= 0 || $name === '') {
            $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Invalid service data.'];
            header('Location: /admin/services');
            exit;
        }

        $this->services->update($id, ['name' => $name, 'description' => $desc, 'estimated_minutes' => $minutes ?: null]);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Service updated.'];
        header('Location: /admin/services');
        exit;
    }

    public function toggle(array $vars = []): void
    {
        $this->requireAdmin();
        $id = (int)($vars['id'] ?? 0);
        if ($id > 0) {
            $this->services->toggle($id);
        }
        header('Location: /admin/services');
        exit;
    }
}
