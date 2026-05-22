<?php
namespace App\Controllers;

use App\Database;
use App\Repositories\AppointmentRepository;
use App\Repositories\JsonPaymentStorage;
use App\Repositories\ServiceRepository;
use App\Services\AppointmentService;
use App\Services\FileUploadService;
use App\Services\PaymentService;
use App\Services\ServiceService;

class AppointmentController
{
    private AppointmentService $appointments;
    private FileUploadService $uploader;
    private PaymentService $payments;
    private ServiceService $services;

    public function __construct()
    {
        $pdo                = Database::getConnection();
        $this->appointments = new AppointmentService(new AppointmentRepository($pdo));
        $this->uploader     = new FileUploadService(__DIR__ . '/../../storage/uploads/');
        $storageFile        = __DIR__ . '/../../storage/payments.json';
        $this->payments     = new PaymentService(new JsonPaymentStorage($storageFile));
        $this->services     = new ServiceService(new ServiceRepository($pdo));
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

        $userId       = (int)($_SESSION['user']['id'] ?? 0);
        $appointments = $this->appointments->getForUser($userId);
        $paidIds      = $this->payments->getPaidAppointmentIds();

        require __DIR__ . '/../../public/Views/Appointments/index.php';
    }

    public function createForm(array $vars = []): void
    {
        $this->requireLogin();

        $services = $this->services->getActive();

        require __DIR__ . '/../../public/Views/Appointments/create.php';
    }

    public function create(array $vars = []): void
    {
        $this->requireLogin();

        $userId          = (int)($_SESSION['user']['id'] ?? 0);
        $serviceId       = (int)($_POST['service_id'] ?? 0);
        $deviceType      = trim((string)($_POST['device_type'] ?? ''));
        $deviceModel     = trim((string)($_POST['device_model'] ?? ''));
        $issueText       = trim((string)($_POST['issue_text'] ?? ''));
        $appointmentTime = trim((string)($_POST['appointment_time'] ?? ''));

        if ($serviceId <= 0 || $deviceType === '' || $issueText === '' || $appointmentTime === '') {
            http_response_code(400);
            echo "Missing required fields";
            return;
        }

        $photoPath = null;
        if (!empty($_FILES['device_photo']['tmp_name'])) {
            try {
                $photoPath = $this->uploader->handleUpload($_FILES['device_photo']);
            } catch (\RuntimeException $e) {
                http_response_code(400);
                echo $e->getMessage();
                return;
            }
        }

        $this->appointments->book($userId, [
            'service_id'       => $serviceId,
            'device_type'      => $deviceType,
            'device_model'     => $deviceModel,
            'issue_text'       => $issueText,
            'photo_path'       => $photoPath,
            'appointment_time' => $appointmentTime,
        ]);

        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Appointment booked successfully!'];
        header('Location: /appointments');
        exit;
    }

    public function servePhoto(array $vars = []): void
    {
        $this->requireLogin();

        $role = $_SESSION['user']['role'] ?? 'client';
        if (!in_array($role, ['admin', 'technician'], true)) {
            http_response_code(403);
            echo "Forbidden";
            return;
        }

        $file      = basename($vars['file'] ?? '');
        $uploadDir = __DIR__ . '/../../storage/uploads/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fullPath = $uploadDir . $file;

        if (!file_exists($fullPath) || !is_file($fullPath)) {
            http_response_code(404);
            echo "File not found";
            return;
        }

        $mime = mime_content_type($fullPath);
        header('Content-Type: ' . $mime);
        header('Content-Length: ' . filesize($fullPath));
        readfile($fullPath);
        exit;
    }

    public function cancel(array $vars = []): void
    {
        $this->requireLogin();

        $appointmentId = (int)($vars['id'] ?? 0);
        $userId        = (int)($_SESSION['user']['id'] ?? 0);

        if ($appointmentId <= 0) {
            http_response_code(400);
            echo "Invalid appointment";
            return;
        }

        $ok = $this->appointments->cancel($appointmentId, $userId);

        if (!$ok) {
            http_response_code(403);
            echo "Cannot cancel this appointment";
            return;
        }

        $_SESSION['flash'] = ['type' => 'warning', 'msg' => 'Appointment cancelled.'];
        header('Location: /appointments');
        exit;
    }

    public function rescheduleForm(array $vars = []): void
    {
        $this->requireLogin();

        $appointmentId = (int)($vars['id'] ?? 0);
        $userId        = (int)($_SESSION['user']['id'] ?? 0);

        $appointment = $this->appointments->findForUser($appointmentId, $userId);

        if (!$appointment) {
            http_response_code(404);
            echo "Appointment not found";
            return;
        }

        if (!in_array(($appointment['status'] ?? 'pending'), ['pending', 'approved'], true)) {
            http_response_code(403);
            echo "Cannot reschedule this appointment";
            return;
        }

        require __DIR__ . '/../../public/Views/Appointments/reschedule.php';
    }

    public function reschedule(array $vars = []): void
    {
        $this->requireLogin();

        $appointmentId = (int)($vars['id'] ?? 0);
        $userId        = (int)($_SESSION['user']['id'] ?? 0);
        $newTime       = trim((string)($_POST['appointment_time'] ?? ''));

        if ($appointmentId <= 0 || $newTime === '') {
            http_response_code(400);
            echo "Invalid request";
            return;
        }

        $ok = $this->appointments->reschedule($appointmentId, $userId, $newTime);

        if (!$ok) {
            http_response_code(403);
            echo "Cannot reschedule this appointment";
            return;
        }

        $_SESSION['flash'] = ['type' => 'info', 'msg' => 'Appointment rescheduled.'];
        header('Location: /appointments');
        exit;
    }
}
