<?php

namespace App\View\Enums;

enum Tone: string
{
    case Default = 'default';
    case Warning = 'warning';
    case Danger = 'danger';

    public function text() {
        return match($this) {
            $this::Default => 'text-hijau',
            $this::Warning => 'text-kuning',
            $this::Danger => 'text-merah',
        };
    }

    public function bg() {
        return match($this) {
            $this::Default => 'bg-hijau-muda',
            $this::Warning => 'bg-kuning-muda',
            $this::Danger => 'bg-merah-muda',
        };
    }

    public function bgSolid() {
        return match($this) {
            $this::Default => 'bg-hijau',
            $this::Warning => 'bg-kuning',
            $this::Danger => 'bg-merah',
        };
    }

    public function border() {
        return match($this) {
            $this::Default => 'border-garis',
            $this::Warning => 'border-kuning-batang',
            $this::Danger => 'border-merah-tua',
        };
    }

    public function color() {
        return match($this) {
            $this::Default => 'var(--color-hijau)',
            $this::Warning => 'var(--color-kuning-batang)',
            $this::Danger => 'var(--color-merah-tua)',
        };
    }
}
