<?php
namespace App\Controllers;

use App\Database;
use App\Repositories\AppointmentRepository;
use App\Services\AppointmentService;

class AdminAnalyticsController
{
    private AppointmentService $appointments;

    public function __construct()
    {
        $pdo                = Database::getConnection();
        $this->appointments = new AppointmentService(new AppointmentRepository($pdo));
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

        $adminStats   = $this->appointments->getAdminStats();
        $statusCounts = $adminStats['status_counts'];
        $bySvc        = $adminStats['by_service'];
        $daily        = $adminStats['daily'];

        $total     = $adminStats['total'];
        $thisWeek  = $adminStats['this_week'];
        $completed = $statusCounts['completed'] ?? 0;
        $rejected  = ($statusCounts['rejected'] ?? 0) + ($statusCounts['cancelled'] ?? 0);
        $active    = ($statusCounts['pending'] ?? 0) + ($statusCounts['approved'] ?? 0) + ($statusCounts['in_progress'] ?? 0);
        $rate      = $total > 0 ? round($completed / $total * 100) : 0;

        require __DIR__ . '/../../public/Views/Admin/analytics.php';
    }
}
