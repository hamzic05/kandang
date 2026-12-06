<?php

namespace App\View\Components\Globals;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Confirm extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        public string $icon = '',
        public string $tone = 'default',
        public string $actName = 'Confirm',
        public string $message = ''
    )
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.globals.confirm');
    }
}
