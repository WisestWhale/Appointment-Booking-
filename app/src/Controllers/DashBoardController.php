<?php
namespace App\Controllers;

use App\Database;
use App\Repositories\AppointmentRepository;
use App\Repositories\JsonPaymentStorage;
use App\Services\AppointmentService;
use App\Services\PaymentService;

class DashboardController
{
    private AppointmentService $appointments;
    private PaymentService $payments;

    public function __construct()
    {
        $pdo                = Database::getConnection();
        $this->appointments = new AppointmentService(new AppointmentRepository($pdo));
        $storageFile        = __DIR__ . '/../../storage/payments.json';
        $this->payments     = new PaymentService(new JsonPaymentStorage($storageFile));
    }

    private function requireLogin(): void
    {
        if (!isset($_SESSION['user']) || !is_array($_SESSION['user'])) {
            header('Location: /login');
            exit;
        }
    }

    public function index(array $vars = []): void
    {
        $this->requireLogin();

        $user   = $_SESSION['user'];
        $role   = $user['role'] ?? 'client';
        $userId = (int)($user['id'] ?? 0);

        $stats = [
            'tech_active'    => 0,
            'tech_completed' => 0,
            'unassigned'     => 0,
        ];

        if ($role === 'technician') {
            $stats = array_merge($stats, $this->appointments->getTechStats($userId));
        }

        if ($role === 'admin') {
            $adminStats = $this->appointments->getAdminStats();
            $stats['total']       = $adminStats['total'];
            $stats['pending']     = $adminStats['pending'];
            $stats['in_progress'] = $adminStats['in_progress'];
            $stats['completed']   = $adminStats['completed'];

            $paymentStats              = $this->payments->getAdminStats();
            $stats['payments_count']   = $paymentStats['count'];
            $stats['payments_total']   = $paymentStats['total'];
        }

        if ($role === 'client') {
            $stats = array_merge($stats, $this->appointments->getClientStats($userId));
        }

        require __DIR__ . '/../../public/Views/Dashboard/index.php';
    }
}
