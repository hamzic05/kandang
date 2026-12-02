<?php

namespace App\View\Components\ui;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class InfoRow extends Component
{
    public string $label;
    /**
     * Create a new component instance.
     */
    public function __construct(
        string $label,
        public string $text
    )
    {
        $this->label = ucwords(str_replace('_', ' ', $label));
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.ui.info_row');
    }
}
