<?php

namespace App\View\Components\Widgets;

use App\View\Enums\Tone;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ArcControlCard extends Component
{
    public array $BRIGHTNESS = [0, 25, 50, 75, 100];
    /**
     * Create a new component instance.
     */
    public function __construct(
        public ?string $own = null,
        public string|int $current = 0,
        public string|int|null $target = null,
        public bool|string $active = false,
        public string $tone = 'default'
    )
    {
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.widgets.arc-control-card');
    }
}
