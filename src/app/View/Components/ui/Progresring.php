<?php

namespace App\View\Components\ui;

use App\View\Enums\Tone;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Progresring extends Component
{
    public Tone $tone;

    public int $current;
    public int $target;
    public int $percentage = 0;
    /**
     * Create a new component instance.
     */
    public function __construct(
        public string $unit,
        string|int $current = 0,
        string|int $target = 0,
        string $tone = 'default'
    )
    {
        $this->tone = Tone::from($tone);
        $this->current = filter_var($current, FILTER_VALIDATE_INT) ?: 0;
        $this->target = filter_var($target, FILTER_VALIDATE_INT) ?: 0;
        $this->percentage = $this->target > 0 ? min(100, round(($this->current / $this->target) * 100)) : 0;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.ui.progresring');
    }
}
