<?php
namespace App\Controllers;

use App\Database;
use App\Repositories\AppointmentRepository;
use App\Services\AppointmentService;

class ApiAppointmentController
{
    private AppointmentService $appointments;

    public function __construct()
    {
        $pdo                = Database::getConnection();
        $this->appointments = new AppointmentService(new AppointmentRepository($pdo));
    }

    public function index(array $vars = []): void
    {
        header('Content-Type: application/json; charset=utf-8');

        if (empty($_SESSION['user'])) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }

        $user = $_SESSION['user'];
        $role = $user['role'] ?? '';
        $id   = (int)($user['id'] ?? 0);

        if ($role === 'admin') {
            $appointments = $this->appointments->getForAdmin();
        } else {
            $appointments = $this->appointments->getForUser($id);
        }

        echo json_encode([
            'count' => count($appointments),
            'data'  => $appointments,
        ]);
    }
}
