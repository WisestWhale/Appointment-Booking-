<?php
namespace App\Interfaces;

interface PaymentStorageInterface
{
    public function loadAll(): array;
    public function save(array $payment): void;
    public function findByChargeId(string $chargeId): ?array;
    public function findByAppointmentId(int $appointmentId): ?array;
    public function getTotalRevenue(): float;
    public function getCount(): int;
}
