<?php
namespace App\Services;

use App\Interfaces\PaymentStorageInterface;

class PaymentService
{
    private const PRICES = [
        'Screen Repair'       => 7999,
        'Battery Replacement' => 4999,
        'Water Damage Check'  => 5999,
    ];
    private const DEFAULT_PRICE    = 4999;
    private const ACCEPT_PREFIXES  = ['4242', '4000056655665556', '5555555555554444'];

    public function __construct(private PaymentStorageInterface $storage) {}

    public function getPrice(string $serviceName): int
    {
        return self::PRICES[$serviceName] ?? self::DEFAULT_PRICE;
    }

    public function charge(
        array $appointment,
        array $user,
        string $cardNumber,
        string $expiry,
        string $cvc,
        string $name
    ): array|string {
        $cardNumber = preg_replace('/\s+/', '', $cardNumber);

        if (strlen($cardNumber) < 13 || $expiry === '' || strlen($cvc) < 3 || $name === '') {
            return 'Please fill in all card details.';
        }

        $accepted = false;
        foreach (self::ACCEPT_PREFIXES as $prefix) {
            if (str_starts_with($cardNumber, $prefix)) {
                $accepted = true;
                break;
            }
        }

        if (!$accepted) {
            return 'Your card was declined. Use test card 4242 4242 4242 4242.';
        }

        $appointmentId = (int)($appointment['id'] ?? 0);

        if ($this->isAlreadyPaid($appointmentId)) {
            return 'This appointment has already been paid.';
        }

        $amountCents = $this->getPrice($appointment['service_name'] ?? '');
        $chargeId    = 'ch_test_' . strtoupper(bin2hex(random_bytes(8)));

        $payment = [
            'charge_id'      => $chargeId,
            'appointment_id' => $appointmentId,
            'service_name'   => $appointment['service_name'] ?? '',
            'customer_name'  => trim(($user['name'] ?? '') . ' ' . ($user['surname'] ?? '')),
            'customer_email' => $user['email'] ?? '',
            'amount'         => $amountCents / 100,
            'card_last4'     => substr($cardNumber, -4),
            'paid_at'        => date('Y-m-d H:i:s'),
        ];

        $this->storage->save($payment);

        return $payment;
    }

    public function getAll(): array
    {
        return $this->storage->loadAll();
    }

    public function findByChargeId(string $id): ?array
    {
        return $this->storage->findByChargeId($id);
    }

    public function isAlreadyPaid(int $appointmentId): bool
    {
        return $this->storage->findByAppointmentId($appointmentId) !== null;
    }

    public function getAdminStats(): array
    {
        return [
            'count' => $this->storage->getCount(),
            'total' => $this->storage->getTotalRevenue(),
        ];
    }

    public function getPaidAppointmentIds(): array
    {
        $payments = $this->storage->loadAll();
        return array_map('intval', array_column($payments, 'appointment_id'));
    }
}
