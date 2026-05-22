<?php
namespace App\Services;

use App\Interfaces\AppointmentRepositoryInterface;

class AppointmentService
{
    public function __construct(private AppointmentRepositoryInterface $repo) {}

    public function getForUser(int $userId): array
    {
        return $this->repo->getByUserId($userId);
    }

    public function getForAdmin(): array
    {
        return $this->repo->allForAdminView();
    }

    public function getForTechnician(int $techId): array
    {
        return $this->repo->allForTechnicianView($techId);
    }

    public function book(int $userId, array $data): int
    {
        $trackingToken = bin2hex(random_bytes(16));

        return $this->repo->create([
            'user_id'          => $userId,
            'service_id'       => $data['service_id'],
            'device_type'      => $data['device_type'],
            'device_model'     => $data['device_model'] ?? '',
            'issue_text'       => $data['issue_text'],
            'photo_path'       => $data['photo_path'] ?? null,
            'appointment_time' => $data['appointment_time'],
            'tracking_token'   => $trackingToken,
        ]);
    }

    public function cancel(int $id, int $userId): bool
    {
        return $this->repo->cancelForUser($id, $userId);
    }

    public function reschedule(int $id, int $userId, string $time): bool
    {
        return $this->repo->rescheduleForUser($id, $userId, $time);
    }

    public function approve(int $id): void
    {
        $this->repo->approve($id);
    }

    public function reject(int $id, string $note): void
    {
        $this->repo->reject($id, $note);
    }

    public function updateStatus(int $id, string $status): void
    {
        $this->repo->updateStatus($id, $status);
    }

    public function assignTechnician(int $id, int $techId): void
    {
        $this->repo->assignToTechnician($id, $techId);
    }

    public function getAdminStats(): array
    {
        $counts = $this->repo->statusCounts();
        return [
            'status_counts' => $counts,
            'total'         => array_sum($counts),
            'pending'       => $counts['pending'] ?? 0,
            'in_progress'   => $counts['in_progress'] ?? 0,
            'completed'     => $counts['completed'] ?? 0,
            'this_week'     => $this->repo->countThisWeek(),
            'by_service'    => $this->repo->countByService(),
            'daily'         => $this->repo->dailyCountsLastDays(14),
        ];
    }

    public function getTechStats(int $techId): array
    {
        return [
            'tech_active'    => $this->repo->technicianActiveCount($techId),
            'tech_completed' => $this->repo->technicianCompletedCount($techId),
            'unassigned'     => $this->repo->unassignedCount(),
        ];
    }

    public function getClientStats(int $userId): array
    {
        $counts = $this->repo->userStatusCounts($userId);
        return [
            'client_total'   => array_sum($counts),
            'client_pending' => $counts['pending'] ?? 0,
            'client_active'  => ($counts['approved'] ?? 0) + ($counts['in_progress'] ?? 0) + ($counts['ready'] ?? 0),
        ];
    }

    public function findForUser(int $id, int $userId): ?array
    {
        return $this->repo->findForUser($id, $userId);
    }

    public function findByToken(string $token): ?array
    {
        return $this->repo->findByToken($token);
    }

    public function findById(int $id): ?array
    {
        return $this->repo->findById($id);
    }

    public function getAppointmentForViewer(int $id, int $userId, string $role): ?array
    {
        // Admins and technicians can see any appointment; clients only their own
        if (in_array($role, ['admin', 'technician'], true)) {
            return $this->repo->findById($id);
        }
        return $this->repo->findForUser($id, $userId);
    }
}
