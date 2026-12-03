<?php

namespace App\View\Components\Ui;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class image extends Component
{
    public string $size;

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

    /**
     * @param string $size
     * @return string
     */
    function getSize(string $size): string {
        return match($size) {
            'sm' => 'size-12 rounded-lg',
            'md' => 'size-25 rounded-xl',
            'lg' => 'size-52 rounded-2xl',
            default => 'size-20 rounded-xl'
        };
    }
}
