<?php

namespace webopstechnologies\LaravelAutopsy;

class Result
{
    public const CRITICAL = 'critical';
    public const WARNING = 'warning';
    public const INFO = 'info';
    public const PASS = 'pass';

    public function __construct(
        public readonly string $id,
        public readonly string $severity,
        public readonly string $category,
        public readonly string $title,
        public readonly string $description,
        public readonly string $recommendation,
        public readonly ?string $file = null,
        public readonly ?int $line = null,
        public readonly int $estimatedFixMinutes = 30
    ) {
    }

    public function isPass(): bool
    {
        return $this->severity === self::PASS;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'severity' => $this->severity,
            'category' => $this->category,
            'title' => $this->title,
            'description' => $this->description,
            'recommendation' => $this->recommendation,
            'file' => $this->file,
            'line' => $this->line,
            'estimated_fix_minutes' => $this->estimatedFixMinutes,
        ];
    }
}
