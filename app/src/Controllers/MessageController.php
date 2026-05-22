<?php
namespace App\Controllers;

use App\Database;
use App\Repositories\AppointmentRepository;
use App\Repositories\MessageRepository;
use App\Services\AppointmentService;
use App\Services\MessageService;

class MessageController
{
    private MessageService $messages;
    private AppointmentService $appointments;

    public function __construct()
    {
        $pdo                = Database::getConnection();
        $this->messages     = new MessageService(new MessageRepository($pdo));
        $this->appointments = new AppointmentService(new AppointmentRepository($pdo));
    }

    private function requireLogin(): void
    {
        if (!isset($_SESSION['user']) || !is_array($_SESSION['user'])) {
            header('Location: /login');
            exit;
        }
    }

    public function thread(array $vars = []): void
    {
        $this->requireLogin();

        $appointmentId = (int)($vars['id'] ?? 0);
        $userId        = (int)($_SESSION['user']['id'] ?? 0);
        $role          = $_SESSION['user']['role'] ?? 'client';

        $appointment = $this->appointments->getAppointmentForViewer($appointmentId, $userId, $role);

        if (!$appointment) {
            http_response_code(404);
            echo "Not found";
            return;
        }

        $messages      = $this->messages->getThread($appointmentId);
        $currentUserId = $userId;

        require __DIR__ . '/../../public/Views/Messages/thread.php';
    }

    public function send(array $vars = []): void
    {
        $this->requireLogin();

        $appointmentId = (int)($vars['id'] ?? 0);
        $userId        = (int)($_SESSION['user']['id'] ?? 0);
        $role          = $_SESSION['user']['role'] ?? 'client';

        $appointment = $this->appointments->getAppointmentForViewer($appointmentId, $userId, $role);

        if (!$appointment) {
            http_response_code(403);
            echo "Forbidden";
            return;
        }

        $body = trim((string)($_POST['body'] ?? ''));

        if ($body === '') {
            header("Location: /appointments/{$appointmentId}/thread");
            exit;
        }

        $this->messages->send($appointmentId, $userId, $body);

        header("Location: /appointments/{$appointmentId}/thread#bottom");
        exit;
    }
}
