<?php

namespace App\View\Components\Ui;

use App\View\Enums\Tone;
use App\View\Enums\Tonev2;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class KpiPill extends Component
{
    public Tonev2 $tone;
    /**
     * Create a new component instance.
     */
    public function __construct(
        public string $pad = 'px-4 py-2.5',
        public ?string $icon = null,
        public string|int|null $value = null,
        public ?string $label = null,
        string $tone = 'default'
    )
    {
        $this->tone = Tonev2::from($tone);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.ui.kpi-pill');
    }
}
