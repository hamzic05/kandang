<?php

namespace App\View\Components\Ui;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Search extends Component
{
    public string $action;
    /**
     * Create a new component instance.
     */
    public function __construct(
        public ?string $name = 'q',
        public string $placeholder = 'search...',
        ?string $action = null
    )
    {
        $this->action = $action ? $action : url()->current();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.ui.search');
    }
}
