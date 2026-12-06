<?php

namespace App\View\Components\Ui;

use App\View\Enums\Tone;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

use function PHPUnit\Framework\isEmpty;

class Button extends Component
{
    public ?Tone $tone;
    /**
     * Create a new component instance.
     */
    public function __construct(
        public string $label = 'Button',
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
        return view('components.ui.button');
    }
}
