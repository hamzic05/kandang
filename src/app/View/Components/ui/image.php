<?php

namespace App\View\Components\ui;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class image extends Component
{
    public string $size;

    /**
     * @param string $size
     * @return string
     */
    function getSize(string $size): string {
        return match($size) {
            'sm' => 'size-12 rounded-lg',
            'md' => 'size-20 rounded-xl',
            'lg' => 'size-52 rounded-2xl',
            default => 'size-20 rounded-xl'
        };
    }
    /**
     * Create a new component instance.
     */
    public function __construct(
        string $size,
        public ?string $src = null,
    )
    {
        $this->size = $this->getSize($size);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.ui.image');
    }
}
