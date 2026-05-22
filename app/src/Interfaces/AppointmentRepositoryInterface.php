<?php
namespace App\Interfaces;

interface AppointmentRepositoryInterface
{
    public function findById(int $id): ?array;
    public function findForUser(int $appointmentId, int $userId): ?array;
    public function findByToken(string $token): ?array;
    public function getByUserId(int $userId): array;
    public function create(array $data): int;
    public function cancelForUser(int $appointmentId, int $userId): bool;
    public function rescheduleForUser(int $appointmentId, int $userId, string $newTime): bool;
    public function allForAdminView(): array;
    public function allForTechnicianView(int $technicianId): array;
    public function assignToTechnician(int $appointmentId, int $technicianId): void;
    public function approve(int $id): void;
    public function reject(int $id, string $note): void;
    public function updateStatus(int $id, string $status): void;
    public function statusCounts(): array;
    public function userStatusCounts(int $userId): array;
    public function technicianActiveCount(int $technicianId): int;
    public function technicianCompletedCount(int $technicianId): int;
    public function unassignedCount(): int;
    public function countByService(): array;
    public function dailyCountsLastDays(int $days): array;
    public function countThisWeek(): int;
}
