<?php
namespace App\Controllers;

use App\Database;
use App\Repositories\AppointmentRepository;
use App\Repositories\JsonPaymentStorage;
use App\Services\AppointmentService;
use App\Services\PaymentService;

class PaymentController
{
    private PaymentService $payments;
    private AppointmentService $appointments;

    public function __construct()
    {
        $pdo                = Database::getConnection();
        $storageFile        = __DIR__ . '/../../storage/payments.json';
        $this->payments     = new PaymentService(new JsonPaymentStorage($storageFile));
        $this->appointments = new AppointmentService(new AppointmentRepository($pdo));
    }

    private function requireLogin(): void
    {
        if (!isset($_SESSION['user']) || !is_array($_SESSION['user'])) {
            header('Location: /login');
            exit;
        }
    }

    private function requireAdmin(): void
    {
        $this->requireLogin();
        if (($_SESSION['user']['role'] ?? '') !== 'admin') {
            http_response_code(403);
            echo "Forbidden";
            exit;
        }
    }

    public function checkout(array $vars = []): void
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

        if ($appointment['status'] !== 'completed') {
            $_SESSION['flash'] = ['type' => 'warning', 'msg' => 'Payment is only available for completed appointments.'];
            header('Location: /appointments');
            exit;
        }

        if ($this->payments->isAlreadyPaid($appointmentId)) {
            $_SESSION['flash'] = ['type' => 'info', 'msg' => 'This appointment has already been paid.'];
            header('Location: /appointments');
            exit;
        }

        $amountCents   = $this->payments->getPrice($appointment['service_name'] ?? '');
        $amountDisplay = number_format($amountCents / 100, 2);

        $error = $_SESSION['pay_error'] ?? null;
        unset($_SESSION['pay_error']);

        require __DIR__ . '/../../public/Views/Payment/checkout.php';
    }

    public function process(array $vars = []): void
    {
        $this->requireLogin();

        $appointmentId = (int)($vars['id'] ?? 0);
        $userId        = (int)($_SESSION['user']['id'] ?? 0);
        $user          = $_SESSION['user'];

        $appointment = $this->appointments->findForUser($appointmentId, $userId);

        if (!$appointment || $appointment['status'] !== 'completed') {
            http_response_code(403);
            echo "Invalid request";
            return;
        }

        $cardNumber = (string)($_POST['card_number'] ?? '');
        $expiry     = trim((string)($_POST['expiry'] ?? ''));
        $cvc        = trim((string)($_POST['cvc'] ?? ''));
        $name       = trim((string)($_POST['cardholder'] ?? ''));

        $result = $this->payments->charge($appointment, $user, $cardNumber, $expiry, $cvc, $name);

        if (is_string($result)) {
            // Error message returned
            if ($result === 'This appointment has already been paid.') {
                $_SESSION['flash'] = ['type' => 'info', 'msg' => $result];
                header('Location: /appointments');
            } else {
                $_SESSION['pay_error'] = $result;
                header("Location: /appointments/{$appointmentId}/pay");
            }
            exit;
        }

        $_SESSION['last_payment'] = $result;
        header('Location: /payments/success');
        exit;
    }

    public function success(array $vars = []): void
    {
        $this->requireLogin();

        $payment = $_SESSION['last_payment'] ?? null;
        unset($_SESSION['last_payment']);

        require __DIR__ . '/../../public/Views/Payment/success.php';
    }

    public function invoiceDownload(array $vars = []): void
    {
        $this->requireLogin();

        $chargeId = $vars['id'] ?? '';
        $payment  = $this->payments->findByChargeId($chargeId);

        if (!$payment) {
            http_response_code(404);
            echo "Invoice not found.";
            return;
        }

        $userEmail = $_SESSION['user']['email'] ?? '';
        $userRole  = $_SESSION['user']['role'] ?? 'client';

        if ($userRole !== 'admin' && $payment['customer_email'] !== $userEmail) {
            http_response_code(403);
            echo "Forbidden.";
            return;
        }

        require __DIR__ . '/../../public/Views/Payment/invoice.php';
    }

    public function adminIndex(array $vars = []): void
    {
        $this->requireAdmin();

        $payments = array_reverse($this->payments->getAll()); // newest first
        $total    = array_sum(array_column($payments, 'amount'));

        require __DIR__ . '/../../public/Views/Admin/payments.php';
    }
}
