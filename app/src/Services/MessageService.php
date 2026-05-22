<?php
namespace App\Services;

use App\Interfaces\MessageRepositoryInterface;

class MessageService
{
    public function __construct(private MessageRepositoryInterface $repo) {}

    public function getThread(int $appointmentId): array
    {
        return $this->repo->getByAppointment($appointmentId);
    }

    public function send(int $appointmentId, int $senderId, string $body): void
    {
        $body = trim($body);
        if ($body === '') {
            return;
        }
        if (mb_strlen($body) > 1000) {
            $body = mb_substr($body, 0, 1000);
        }
        $this->repo->create($appointmentId, $senderId, $body);
    }
}
