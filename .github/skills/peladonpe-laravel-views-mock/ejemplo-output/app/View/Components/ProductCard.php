<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ProductCard extends Component
{
    /**
     * Create a new component instance.
     *
     * @param  array{
     *     id: int,
     *     name: string,
     *     description: string,
     *     price: float|int,
     *     final_price?: float|int,
     *     offer?: array{name: string, discount_percentage: float|int}|null
     * }  $product
     */
    public function __construct(
        public array $product,
        public string $class = '',
    ) {}

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.product-card');
    }
}
