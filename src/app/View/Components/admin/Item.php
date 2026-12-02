<?php

namespace App\View\Components\admin;

use App\Models\Medicine;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Model;
use Illuminate\View\Component;

class Item extends Component
{
    /**
     * @param Model $model
     * @return string
     */
    public function getModelKey(Model $model): string {
        return str(class_basename($model))->snake('.')->toString();
    }

    /**
     * Create a new component instance.
     */
    public function __construct(
        public ?Model $model = null
    )
    {

    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.admin.item');
    }
}
