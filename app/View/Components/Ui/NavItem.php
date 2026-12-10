<?php

namespace App\View\Components\Ui;

use App\View\Enums\Tone;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class NavItem extends Component
{
    public Tone $tone;
    /**
     * Create a new component instance.
     */
    public function __construct(
        public string $route = '#',
        public bool $isActive = false,
        public string $name = 'menu',
        string $tone = 'default'
    )
    {
        $this->tone = Tone::from($tone);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.ui.nav-item');
    }
}
