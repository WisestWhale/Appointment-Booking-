<?php
namespace App\Models;

class Service
{
    public function __construct(
        public readonly int     $id,
        public readonly string  $name,
        public readonly ?string $description,
        public readonly ?int    $estimatedMinutes,
        public readonly bool    $active,
    ) {}

    public static function fromArray(array $d): self
    {
        return new self(
            id:               (int)($d['id'] ?? 0),
            name:             $d['name'] ?? '',
            description:      $d['description'] ?? null,
            estimatedMinutes: isset($d['estimated_minutes']) ? (int)$d['estimated_minutes'] : null,
            active:           (bool)($d['active'] ?? true),
        );
    }

    public function toArray(): array
    {
        return [
            'id'                => $this->id,
            'name'              => $this->name,
            'description'       => $this->description,
            'estimated_minutes' => $this->estimatedMinutes,
            'active'            => $this->active,
        ];
    }

    public function estimatedLabel(): string
    {
        if ($this->estimatedMinutes === null) {
            return 'TBD';
        }
        if ($this->estimatedMinutes < 60) {
            return $this->estimatedMinutes . ' min';
        }
        $h = intdiv($this->estimatedMinutes, 60);
        $m = $this->estimatedMinutes % 60;
        return $m > 0 ? "{$h}h {$m}m" : "{$h}h";
    }
}
