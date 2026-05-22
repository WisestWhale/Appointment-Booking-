<?php
namespace App\Models;

class Message
{
    public function __construct(
        public readonly int    $id,
        public readonly int    $appointmentId,
        public readonly int    $senderId,
        public readonly string $body,
        public readonly string $createdAt,

        // Joined fields
        public readonly ?string $senderName  = null,
        public readonly ?string $senderRole  = null,
    ) {}

    public static function fromArray(array $d): self
    {
        return new self(
            id:            (int)($d['id'] ?? 0),
            appointmentId: (int)($d['appointment_id'] ?? 0),
            senderId:      (int)($d['sender_id'] ?? 0),
            body:          $d['body'] ?? '',
            createdAt:     $d['created_at'] ?? '',
            senderName:    $d['sender_name'] ?? null,
            senderRole:    $d['sender_role'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'id'             => $this->id,
            'appointment_id' => $this->appointmentId,
            'sender_id'      => $this->senderId,
            'body'           => $this->body,
            'created_at'     => $this->createdAt,
            'sender_name'    => $this->senderName,
            'sender_role'    => $this->senderRole,
        ];
    }

    public function isFromStaff(): bool
    {
        return in_array($this->senderRole, ['admin', 'technician'], true);
    }

    public function formattedTime(): string
    {
        return date('d M H:i', strtotime($this->createdAt));
    }
}
