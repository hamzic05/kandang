<?php

namespace App\View\Components\Ui;

use App\View\Enums\Tone;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Progresarc extends Component
{
    public Tone $tone;
    public int $percentage;
    /**
     * Create a new component instance.
     */
    public function __construct(
        public string|int $current = 0,
        public string|int|null $target = null,
        public string $label = 'Menyala',
        public bool|string $slider = false,
        string $tone = 'default'
    )
    {
        $this->current = filter_var($this->current, FILTER_VALIDATE_INT) ?: 0;
        $this->target = filter_var($this->target, FILTER_VALIDATE_INT) ?: null;
        $this->percentage = min(100, ($this->target === null ? $this->current : round(($this->current / $this->target) * 100)));
        $this->slider = filter_var($this->slider, FILTER_VALIDATE_BOOL) ?: false;
        $this->tone = Tone::from($tone);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.ui.progresarc');
    }
}
