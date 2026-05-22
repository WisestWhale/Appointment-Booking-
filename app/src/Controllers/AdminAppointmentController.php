<?php
namespace App\Controllers;

use App\Database;
use App\Repositories\AppointmentRepository;
use App\Services\AppointmentService;

class AdminAppointmentController
{
    private AppointmentService $appointments;

    public function __construct()
    {
        $pdo                = Database::getConnection();
        $this->appointments = new AppointmentService(new AppointmentRepository($pdo));
    }

    private function requireStaff(): void
    {
        if (!isset($_SESSION['user']) || !is_array($_SESSION['user'])) {
            header('Location: /login');
            exit;
        }

        $role = $_SESSION['user']['role'] ?? 'client';
        if (!in_array($role, ['admin', 'technician'], true)) {
            http_response_code(403);
            echo "Forbidden";
            exit;
        }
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
        $this->requireStaff();

        $role   = $_SESSION['user']['role'] ?? 'client';
        $userId = (int)($_SESSION['user']['id'] ?? 0);

        if ($role === 'technician') {
            $appointments = $this->appointments->getForTechnician($userId);
        } else {
            $appointments = $this->appointments->getForAdmin();
        }

        require __DIR__ . '/../../public/Views/Admin/appointments.php';
    }

    public function approve(array $vars = []): void
    {
        $this->requireAdmin();
        $id = (int)($vars['id'] ?? 0);
        $this->appointments->approve($id);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Appointment approved.'];
        header('Location: /admin/appointments');
        exit;
    }

    public function reject(array $vars = []): void
    {
        $this->requireAdmin();
        $id   = (int)($vars['id'] ?? 0);
        $note = trim((string)($_POST['note'] ?? ''));
        $this->appointments->reject($id, $note);
        $_SESSION['flash'] = ['type' => 'warning', 'msg' => 'Appointment rejected.'];
        header('Location: /admin/appointments');
        exit;
    }

    public function updateStatus(array $vars = []): void
    {
        $this->requireStaff();

        $id     = (int)($vars['id'] ?? 0);
        $status = trim((string)($_POST['status'] ?? ''));

        $allowed = ['pending', 'approved', 'rejected', 'in_progress', 'completed'];
        if (!in_array($status, $allowed, true)) {
            http_response_code(400);
            echo "Invalid status";
            return;
        }

        $this->appointments->updateStatus($id, $status);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Status updated.'];
        header('Location: /admin/appointments');
        exit;
    }

    public function export(array $vars = []): void
    {
        $this->requireAdmin();

        $appointments = $this->appointments->getForAdmin();

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="appointments_' . date('Y-m-d') . '.csv"');
        header('Pragma: no-cache');

        $out = fopen('php://output', 'w');
        fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM for Excel
        fputcsv($out, ['ID', 'Customer', 'Email', 'Service', 'Device', 'Model', 'Issue', 'Status', 'Technician', 'Scheduled', 'Created', 'Admin Note']);

        foreach ($appointments as $a) {
            fputcsv($out, [
                $a['id'],
                $a['customer_name'],
                $a['customer_email'],
                $a['service_name'],
                $a['device_type'],
                $a['device_model'] ?? '',
                $a['issue_text'] ?? '',
                $a['status'],
                $a['technician_name'] ?? '',
                $a['appointment_time'],
                $a['created_at'],
                $a['admin_note'] ?? '',
            ]);
        }

        fclose($out);
        exit;
    }

    public function take(array $vars = []): void
    {
        $this->requireStaff();

        $role = $_SESSION['user']['role'] ?? 'client';
        if ($role !== 'technician') {
            http_response_code(403);
            echo "Forbidden";
            exit;
        }

        $id     = (int)($vars['id'] ?? 0);
        $userId = (int)($_SESSION['user']['id'] ?? 0);

        $this->appointments->assignTechnician($id, $userId);

        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Job claimed! Get to work.'];
        header('Location: /admin/appointments');
        exit;
    }
}
