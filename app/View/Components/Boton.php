<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Boton extends Component
{
    public $texto;
    public $icon;
    public $color;
    public $id;
    public $class;
    public $size;
    public $outline;
    public function __construct(
        $texto = '',
        $icon = '',
        $color = 'primary',
        $id = '',
        $class = 'ms-2',
        $size = '',
        $outline = false
    ) {
        $this->texto = $texto;
        $this->icon = $icon;
        $this->color = $color;
        $this->id = $id;
        $this->class = $class;
        $this->size = $size;
        $this->outline = filter_var($outline, FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.boton');
    }
}
