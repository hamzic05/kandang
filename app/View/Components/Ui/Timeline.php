<?php

namespace App\View\Components\Ui;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\View\Component;

class Timeline extends Component
{
    public ?int $nextId;
    /**
     * Create a new component instance.
     */
    public function __construct(
        public Collection|SupportCollection|null $steps  = null
    )
    {
        $this->nextId = $steps->firstWhere('done', false)?->id;
        // dd($this->nextId);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.ui.timeline');
    }
}
