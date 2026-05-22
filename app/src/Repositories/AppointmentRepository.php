<?php
namespace App\Repositories;

use App\Interfaces\AppointmentRepositoryInterface;
use PDO;

class AppointmentRepository implements AppointmentRepositoryInterface
{
    public function __construct(private PDO $pdo) {}

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT a.*, s.name AS service_name FROM appointments a LEFT JOIN services s ON s.id = a.service_id WHERE a.id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function findForUser(int $appointmentId, int $userId): ?array
    {
        $stmt = $this->pdo->prepare("
            SELECT a.*, s.name AS service_name
            FROM appointments a
            LEFT JOIN services s ON s.id = a.service_id
            WHERE a.id = :id AND a.user_id = :uid
            LIMIT 1
        ");
        $stmt->execute([':id' => $appointmentId, ':uid' => $userId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function findByToken(string $token): ?array
    {
        $stmt = $this->pdo->prepare("
            SELECT a.*, s.name AS service_name,
                   CONCAT(u.name,' ',u.surname) AS customer_name,
                   CONCAT(t.name,' ',t.surname) AS technician_name
            FROM appointments a
            LEFT JOIN services s ON s.id = a.service_id
            LEFT JOIN users u ON u.id = a.user_id
            LEFT JOIN users t ON t.id = a.technician_id
            WHERE a.tracking_token = :token
            LIMIT 1
        ");
        $stmt->execute([':token' => $token]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function getByUserId(int $userId): array
    {
        $stmt = $this->pdo->prepare("
            SELECT
                a.*,
                s.name AS service_name,
                t.email AS technician_email,
                CONCAT(t.name, ' ', t.surname) AS technician_name
            FROM appointments a
            LEFT JOIN services s ON s.id = a.service_id
            LEFT JOIN users t ON t.id = a.technician_id
            WHERE a.user_id = :uid
            ORDER BY a.appointment_time DESC
        ");
        $stmt->execute([':uid' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO appointments (user_id, service_id, device_type, device_model, issue_text, photo_path, appointment_time, status, tracking_token)
            VALUES (:user_id, :service_id, :device_type, :device_model, :issue_text, :photo_path, :appointment_time, 'pending', :tracking_token)
        ");
        $stmt->execute([
            ':user_id'          => $data['user_id'],
            ':service_id'       => $data['service_id'],
            ':device_type'      => $data['device_type'],
            ':device_model'     => $data['device_model'],
            ':issue_text'       => $data['issue_text'],
            ':photo_path'       => $data['photo_path'] ?? null,
            ':appointment_time' => $data['appointment_time'],
            ':tracking_token'   => $data['tracking_token'] ?? null,
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function cancelForUser(int $appointmentId, int $userId): bool
    {
        $stmt = $this->pdo->prepare("
            UPDATE appointments
            SET status = 'rejected', admin_note = 'Cancelled by customer'
            WHERE id = :id
              AND user_id = :uid
              AND status IN ('pending','approved')
        ");
        $stmt->execute([':id' => $appointmentId, ':uid' => $userId]);
        return $stmt->rowCount() > 0;
    }

    public function rescheduleForUser(int $appointmentId, int $userId, string $newTime): bool
    {
        $stmt = $this->pdo->prepare("
            UPDATE appointments
            SET appointment_time = :t
            WHERE id = :id
              AND user_id = :uid
              AND status IN ('pending','approved')
        ");
        $stmt->execute([':t' => $newTime, ':id' => $appointmentId, ':uid' => $userId]);
        return $stmt->rowCount() > 0;
    }

    public function allForAdminView(): array
    {
        $stmt = $this->pdo->query("
            SELECT
                a.*,
                u.email AS customer_email,
                CONCAT(u.name, ' ', u.surname) AS customer_name,
                s.name AS service_name,
                t.email AS technician_email,
                CONCAT(t.name, ' ', t.surname) AS technician_name
            FROM appointments a
            JOIN users u ON u.id = a.user_id
            LEFT JOIN services s ON s.id = a.service_id
            LEFT JOIN users t ON t.id = a.technician_id
            ORDER BY a.id DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function allForTechnicianView(int $technicianId): array
    {
        $stmt = $this->pdo->prepare("
            SELECT
                a.*,
                u.email AS customer_email,
                CONCAT(u.name, ' ', u.surname) AS customer_name,
                s.name AS service_name,
                t.email AS technician_email,
                CONCAT(t.name, ' ', t.surname) AS technician_name
            FROM appointments a
            JOIN users u ON u.id = a.user_id
            LEFT JOIN services s ON s.id = a.service_id
            LEFT JOIN users t ON t.id = a.technician_id
            WHERE a.technician_id IS NULL OR a.technician_id = :tid
            ORDER BY a.id DESC
        ");
        $stmt->execute([':tid' => $technicianId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function assignToTechnician(int $appointmentId, int $technicianId): void
    {
        $stmt = $this->pdo->prepare("
            UPDATE appointments
            SET technician_id = :tid, status = 'in_progress'
            WHERE id = :id AND technician_id IS NULL
        ");
        $stmt->execute([':tid' => $technicianId, ':id' => $appointmentId]);
    }

    public function approve(int $id): void
    {
        $stmt = $this->pdo->prepare("UPDATE appointments SET status = 'approved' WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }

    public function reject(int $id, string $note): void
    {
        $stmt = $this->pdo->prepare("UPDATE appointments SET status = 'rejected', admin_note = :note WHERE id = :id");
        $stmt->execute([':note' => $note, ':id' => $id]);
    }

    public function updateStatus(int $id, string $status): void
    {
        $stmt = $this->pdo->prepare("UPDATE appointments SET status = :status WHERE id = :id");
        $stmt->execute([':status' => $status, ':id' => $id]);
    }

    public function statusCounts(): array
    {
        $stmt = $this->pdo->query("SELECT status, COUNT(*) AS cnt FROM appointments GROUP BY status");
        $out = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
            $out[$r['status']] = (int)$r['cnt'];
        }
        return $out;
    }

    public function userStatusCounts(int $userId): array
    {
        $stmt = $this->pdo->prepare("SELECT status, COUNT(*) AS cnt FROM appointments WHERE user_id = :uid GROUP BY status");
        $stmt->execute([':uid' => $userId]);
        $out = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
            $out[$r['status']] = (int)$r['cnt'];
        }
        return $out;
    }

    public function technicianActiveCount(int $technicianId): int
    {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM appointments WHERE technician_id = :tid AND status = 'in_progress'");
        $stmt->execute([':tid' => $technicianId]);
        return (int)$stmt->fetchColumn();
    }

    public function technicianCompletedCount(int $technicianId): int
    {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM appointments WHERE technician_id = :tid AND status = 'completed'");
        $stmt->execute([':tid' => $technicianId]);
        return (int)$stmt->fetchColumn();
    }

    public function unassignedCount(): int
    {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM appointments WHERE technician_id IS NULL AND status IN ('pending','approved')");
        return (int)$stmt->fetchColumn();
    }

    public function countByService(): array
    {
        $stmt = $this->pdo->query("
            SELECT COALESCE(s.name,'Unknown') AS name, COUNT(*) AS cnt
            FROM appointments a
            LEFT JOIN services s ON s.id = a.service_id
            GROUP BY s.id
            ORDER BY cnt DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function dailyCountsLastDays(int $days = 14): array
    {
        $stmt = $this->pdo->prepare("
            SELECT DATE(created_at) AS day, COUNT(*) AS cnt
            FROM appointments
            WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL :d DAY)
            GROUP BY DATE(created_at)
            ORDER BY day ASC
        ");
        $stmt->execute([':d' => $days]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        $out = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $out[date('Y-m-d', strtotime("-{$i} days"))] = 0;
        }
        foreach ($rows as $r) {
            if (isset($out[$r['day']])) {
                $out[$r['day']] = (int)$r['cnt'];
            }
        }
        return $out;
    }

    public function countThisWeek(): int
    {
        return (int)$this->pdo->query("SELECT COUNT(*) FROM appointments WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)")->fetchColumn();
    }
}
