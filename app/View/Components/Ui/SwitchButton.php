<?php

namespace App\View\Components\Ui;

use App\View\Enums\Tone;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class SwitchButton extends Component
{
    public Tone $tone;
    /**
     * Create a new component instance.
     */
    public function __construct(
        public string $icon = 'fa-power-off',
        public bool|string $disabled = false,
        public bool|string $checked = false,
        string $tone = 'default'
    )
    {
        // $this->disabled = filter_var($this->disabled, FILTER_VALIDATE_BOOL) ?: false;
        // $this->checked = filter_var($this->checked, FILTER_VALIDATE_BOOL) ?: false;
        $this->tone = Tone::from($tone);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.ui.switch-button');
    }
}
