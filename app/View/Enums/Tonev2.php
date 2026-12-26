<?php

namespace App\View\Enums;

enum Tonev2: string
{
    case Default = 'default';
    case Warning = 'warning';
    case Danger = 'danger';
    case White = 'white';

    public function text(): string {
        return 'tone-text';
    }

    public function bg(): string {
        return 'tone-bg';
    }

    public function bgHover(): string {
        return 'tone-bg-hover';
    }

    public function bgSolid(): string {
        return 'tone-bg-solid';
    }

    public function border(): string {
        return 'tone-border';
    }

    public function borderv2(): string {
        return 'tone-border-v2';
    }

    public function rawBorder(): string {
        return 'tone-raw-border';
    }

    public function color(): string {
        return 'var(--tone-color)';
    }

    public function varSoft(): string {
        return 'var(--tone-soft)';
    }

    public function scheme(): string {
        return implode(' ', [
            $this->text(),
            $this->bg(),
            'tone-scheme-hover',
        ]);
    }

    public function schemeSolid(): string {
        return implode(' ', [
            'tone-text-inverse',
            $this->bgSolid(),
            'tone-solid-hover',
        ]);
    }

    public function hoverSoft(): string {
        return 'tone-hover-soft';
    }

    public function hoverSolid(): string {
        return 'tone-hover-solid';
    }

    public function solid(): string {
        return implode(' ', [
            $this->bgSolid(),
            'tone-text-inverse',
        ]);
    }
}
