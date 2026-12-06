<?php

namespace App\View\Components\Ui;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\View\Component;
use InvalidArgumentException;

class Table extends Component
{
    public function formatValue(mixed $value): mixed {
        if($value instanceof Carbon) return $this->humanDateTime($value);
        return $value;
    }

    private function humanDateTime(Carbon $created_at): string {
        $clock = $created_at->format('H.i');
        return match(true) {
            $created_at->isToday() => "Hari ini pukul\t" . $clock,
            $created_at->isYesterday() => "Kemarin pukul\t" . $clock,
            default => $created_at->locale('id')->isoFormat('D MMM') . " " . $clock
        };
    }

    /**
     * Create a new component instance.
     */
    public function __construct(
        public array $columns = [],
        public ?SupportCollection $rows = null
    )
    {
        foreach($this->columns as $h => $k) {
            if(!is_string($h)) throw new InvalidArgumentException('Column must be string!');
        }

        $rows ??= collect();     
    }

    /**     
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.ui.table');
    }
}
