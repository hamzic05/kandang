<?php

namespace App\View\Components\Admin;

use App\View\Enums\Tone;
use App\View\Enums\Tonev2;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Cardv2 extends Component
{
    public Tonev2 $tone;
    /**
     * Create a new component instance.
     */
    public function __construct(
        public string $title = '',
        public ?string $icon = null,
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
        return view('components.admin.cardv2');
    }
}
