<?php

namespace App\View\Components;

use App\Models\Product;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ProductCard extends Component
{
    /**
     * The product instance.
     */
    public Product $product;

    /**
     * Optional CSS class for styling.
     */
    public string $class;

    /**
     * Create a new component instance.
     */
    public function __construct(Product $product, string $class = '')
    {
        $this->product = $product;
        $this->class = $class;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.product-card');
    }
}
