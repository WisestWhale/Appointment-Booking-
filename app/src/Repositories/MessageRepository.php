<?php
namespace App\Repositories;

use App\Interfaces\MessageRepositoryInterface;
use PDO;

class MessageRepository implements MessageRepositoryInterface
{
    public function __construct(private PDO $pdo) {}

    public function getByAppointment(int $appointmentId): array
    {
        $stmt = $this->pdo->prepare("
            SELECT m.*, CONCAT(u.name,' ',u.surname) AS sender_name, u.role AS sender_role
            FROM messages m
            JOIN users u ON u.id = m.sender_id
            WHERE m.appointment_id = :appt
            ORDER BY m.created_at ASC
        ");
        $stmt->execute([':appt' => $appointmentId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function create(int $appointmentId, int $senderId, string $body): void
    {
        $stmt = $this->pdo->prepare("INSERT INTO messages (appointment_id, sender_id, body) VALUES (:a, :s, :b)");
        $stmt->execute([':a' => $appointmentId, ':s' => $senderId, ':b' => $body]);
    }

    public function countByAppointment(int $appointmentId): int
    {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM messages WHERE appointment_id = :a");
        $stmt->execute([':a' => $appointmentId]);
        return (int)$stmt->fetchColumn();
    }
}
