<?php
namespace App\Models;

class Appointment
{
    public function __construct(
        public readonly int     $id,
        public readonly int     $userId,
        public readonly int     $serviceId,
        public readonly string  $deviceType,
        public readonly ?string $deviceModel,
        public readonly string  $issueText,
        public readonly ?string $photoPath,
        public readonly string  $appointmentTime,
        public readonly string  $status,
        public readonly ?string $adminNote,
        public readonly ?int    $technicianId,
        public readonly ?string $trackingToken,
        public readonly string  $createdAt,
        public readonly string  $updatedAt,

        // Joined fields — populated by repository queries that JOIN related tables
        public readonly ?string $serviceName     = null,
        public readonly ?string $technicianName  = null,
        public readonly ?string $technicianEmail = null,
        public readonly ?string $customerName    = null,
        public readonly ?string $customerEmail   = null,
    ) {}

    /** Hydrate from a raw PDO FETCH_ASSOC row */
    public static function fromArray(array $d): self
    {
        return new self(
            id:              (int)($d['id'] ?? 0),
            userId:          (int)($d['user_id'] ?? 0),
            serviceId:       (int)($d['service_id'] ?? 0),
            deviceType:      $d['device_type'] ?? '',
            deviceModel:     $d['device_model'] ?? null,
            issueText:       $d['issue_text'] ?? '',
            photoPath:       $d['photo_path'] ?? null,
            appointmentTime: $d['appointment_time'] ?? '',
            status:          $d['status'] ?? 'pending',
            adminNote:       $d['admin_note'] ?? null,
            technicianId:    isset($d['technician_id']) ? (int)$d['technician_id'] : null,
            trackingToken:   $d['tracking_token'] ?? null,
            createdAt:       $d['created_at'] ?? '',
            updatedAt:       $d['updated_at'] ?? '',
            serviceName:     $d['service_name'] ?? null,
            technicianName:  $d['technician_name'] ?? null,
            technicianEmail: $d['technician_email'] ?? null,
            customerName:    $d['customer_name'] ?? null,
            customerEmail:   $d['customer_email'] ?? null,
        );
    }

    /** Dump back to array (for views that use array syntax) */
    public function toArray(): array
    {
        return [
            'id'               => $this->id,
            'user_id'          => $this->userId,
            'service_id'       => $this->serviceId,
            'device_type'      => $this->deviceType,
            'device_model'     => $this->deviceModel,
            'issue_text'       => $this->issueText,
            'photo_path'       => $this->photoPath,
            'appointment_time' => $this->appointmentTime,
            'status'           => $this->status,
            'admin_note'       => $this->adminNote,
            'technician_id'    => $this->technicianId,
            'tracking_token'   => $this->trackingToken,
            'created_at'       => $this->createdAt,
            'updated_at'       => $this->updatedAt,
            'service_name'     => $this->serviceName,
            'technician_name'  => $this->technicianName,
            'technician_email' => $this->technicianEmail,
            'customer_name'    => $this->customerName,
            'customer_email'   => $this->customerEmail,
        ];
    }

    // Domain helpers
    public function isPending(): bool     { return $this->status === 'pending'; }
    public function isApproved(): bool    { return $this->status === 'approved'; }
    public function isInProgress(): bool  { return $this->status === 'in_progress'; }
    public function isReady(): bool       { return $this->status === 'ready'; }
    public function isCompleted(): bool   { return $this->status === 'completed'; }
    public function isCancelled(): bool   { return in_array($this->status, ['rejected', 'cancelled'], true); }
    public function canReschedule(): bool { return in_array($this->status, ['pending', 'approved'], true); }
    public function hasPhoto(): bool      { return $this->photoPath !== null; }
}
