<?php

namespace App\View\Components\Ui;

use App\View\Enums\Tone;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AButton extends Component
{
    public ?Tone $tone;
    /**
     * Create a new component instance.
     */
    public function __construct(
        public string $route = '#',
        public array|string|int $params = [],
        public string $icon = '',
        public string $name = '',
        string $tone = ''
    )
    {
        $this->tone = $tone !== '' ? Tone::from($tone) : null;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.ui.a_button');
    }
}
