<?php
namespace App\Repositories;

use App\Interfaces\PaymentStorageInterface;

class JsonPaymentStorage implements PaymentStorageInterface
{
    public function __construct(private string $storagePath) {}

    public function loadAll(): array
    {
        if (!file_exists($this->storagePath)) {
            return [];
        }
        $data = json_decode(file_get_contents($this->storagePath), true);
        return is_array($data) ? $data : [];
    }

    public function save(array $payment): void
    {
        $dir = dirname($this->storagePath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $payments   = $this->loadAll();
        $payments[] = $payment;
        file_put_contents($this->storagePath, json_encode($payments, JSON_PRETTY_PRINT));
    }

    public function findByChargeId(string $chargeId): ?array
    {
        foreach ($this->loadAll() as $p) {
            if (($p['charge_id'] ?? '') === $chargeId) {
                return $p;
            }
        }
        return null;
    }

    public function findByAppointmentId(int $appointmentId): ?array
    {
        foreach ($this->loadAll() as $p) {
            if ((int)($p['appointment_id'] ?? 0) === $appointmentId) {
                return $p;
            }
        }
        return null;
    }

    public function getTotalRevenue(): float
    {
        return (float)array_sum(array_column($this->loadAll(), 'amount'));
    }

    public function getCount(): int
    {
        return count($this->loadAll());
    }
}
