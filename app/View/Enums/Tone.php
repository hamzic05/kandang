<?php

namespace App\View\Enums;

enum Tone: string
{
    case Default = 'default';
    case Warning = 'warning';
    case Danger = 'danger';
    case White = 'white';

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

    public function bgHover() {
        return match($this) {
            $this::Default => 'hover:bg-hijau',
            $this::Warning => 'hover:bg-kuning-tua',
            $this::Danger => 'hover:bg-merah-tua',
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
            $this::Default => 'border border-garis',
            $this::Warning => 'border border-kuning-batang',
            $this::Danger => 'border border-merah-tua',
        };
    }

    public function borderv2() {
        return match($this) {
            $this::Default => 'border border-hijau',
            $this::Warning => 'border border-kuning',
            $this::Danger => 'border border-merah',
        };
    }

    public function rawBorder() {
        return match($this) {
            $this::Default => 'border-hijau',
            $this::Warning => 'border-kuning',
            $this::Danger => 'border-merah',
        };
    }

    public function color() {
        return match($this) {
            $this::Default => 'var(--color-hijau)',
            $this::Warning => 'var(--color-kuning-batang)',
            $this::Danger => 'var(--color-merah-tua)',
        };
    }

    public function varSoft() {
        return match($this) {
            $this::Default => 'var(--color-hijau-muda)',
            $this::Warning => 'var(--color-kuning-muda)',
            $this::Danger => 'var(--color-merah-muda)',
        };
    }

    public function scheme(): string {
        return match($this) {
            $this::Default => 'text-hijau bg-hijau-muda hover:bg-hijau-muda-hover',
            $this::Warning => 'text-kuning bg-kuning-muda hover:bg-kuning-muda-hover',
            $this::Danger => 'text-merah bg-merah-muda hover:bg-hijau-merah-hover',
            $this::White => 'text-black bg-white hover:bg-stone-100'
        };
    }

    public function schemeSolid(): string {
        return match($this) {
            $this::Default => 'text-white bg-hijau hover:bg-hijau-tua',
            $this::Warning => 'text-white bg-kuning hover:bg-kuning-tua',
            $this::Danger => 'text-white bg-merah hover:bg-merah-tua',
            $this::White => 'text-black bg-white hover:bg-stone-100'
        };
    }

    public function hoverSoft() {
        return match($this) {
            $this::Default => 'hover:bg-hijau-muda hover:text-hijau',
            $this::Warning => 'hover:bg-kuning-muda hover:text-kuning',
            $this::Danger => 'hover:bg-merah-muda hover:text-merah'
        };
    }

    public function hoverSolid() {
        return match($this) {
            $this::Default => 'hover:bg-hijau hover:text-white',
            $this::Warning => 'hover:bg-kuning hover:text-white',
            $this::Danger => 'hover:bg-merah hover:text-white'
        };
    }

    public function solid(): string {
        return match($this) {
            $this::Default => 'bg-hijau text-white',
            $this::Warning => 'bg-kuning text-white',
            $this::Danger => 'bg-merah text-white',
        };
    }
}
