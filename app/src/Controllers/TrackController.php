<?php
namespace App\Controllers;

use App\Database;
use App\Repositories\AppointmentRepository;
use App\Services\AppointmentService;

class TrackController
{
    private AppointmentService $appointments;

    public function __construct()
    {
        $pdo                = Database::getConnection();
        $this->appointments = new AppointmentService(new AppointmentRepository($pdo));
    }

    public function show(array $vars = []): void
    {
        $token = trim($vars['token'] ?? '');

        if ($token === '') {
            http_response_code(404);
            echo "Not found";
            return;
        }

        $appointment = $this->appointments->findByToken($token);

        if (!$appointment) {
            http_response_code(404);
            echo "Tracking link not found or expired.";
            return;
        }

        $stepOrder  = ['pending' => 0, 'approved' => 1, 'in_progress' => 2, 'ready' => 3, 'completed' => 4];
        $stepLabels = ['Submitted', 'Approved', 'In Progress', 'Ready for Pickup', 'Completed'];

        require __DIR__ . '/../../public/Views/Track/index.php';
    }
}
