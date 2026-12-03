<?php

namespace App\View\Components\Admin;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\View\Component;

class Category extends Component
{
    public array $categories = [];
    public string $tableName = '';
    public string $activeCategory;

    /**
     * @param array<string, string> $carry
     * @param string $key
     * @return array<string, string>
     */
    private function categoryMapBuilder(array $carry, string $key): array {
        $key = strtolower(trim($key));
        if($key === '') return $carry;

        $carry[$key] = ucwords(str_replace('_', ' ', $key));
        return $carry;
    }

    /**
     * @param array<mixed> $categories
     * @return array<string, string>
     */
    private function categoryMap(array $categories): array {
        $keys = array_map(fn($cat) => (string) $cat, $categories);
        $init = ['all' => 'Semua'];
        return array_reduce($keys, $this->categoryMapBuilder(...), $init);
    }

    /**
     * Create a new component instance.
     */
    public function __construct(
        array|Collection|SupportCollection $categories,
        string $tableName
        )
    {
        $categories = $categories instanceof Collection || $categories instanceof SupportCollection ? $categories->all() : $categories;

        $this->categories = $this->categoryMap($categories);
        $this->tableName = strtolower(str_replace('_', '.', trim($tableName)));
        $this->activeCategory = request('category', 'all');
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.admin.category');
    }
}
