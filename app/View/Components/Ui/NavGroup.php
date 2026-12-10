<?php

namespace App\View\Components\Ui;

use App\View\Enums\Tone;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Illuminate\Support\Str;

class NavGroup extends Component
{
    public ?string $target;
    public Tone $tone;
    /**
     * Create a new component instance.
     */
    public function __construct(
        public string $name = 'menu',
        public bool $isActive = false,
        public ?string $endIcon = 'fa-chevron-right', 
        public ?string $endIconTarget = 'fa-chevron-down', 
        string $tone = 'default'
    )
    {
        $this->target = Str::snake($name);
        $this->tone = Tone::from($tone);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.ui.nav-group');
    }
}
