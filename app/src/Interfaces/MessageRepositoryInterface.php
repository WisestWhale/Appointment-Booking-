<?php
namespace App\Interfaces;

interface MessageRepositoryInterface
{
    public function getByAppointment(int $appointmentId): array;
    public function create(int $appointmentId, int $senderId, string $body): void;
    public function countByAppointment(int $appointmentId): int;
}
