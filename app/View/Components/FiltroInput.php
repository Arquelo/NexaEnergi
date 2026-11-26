<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FiltroInput extends Component
{
    public $label;
    public $name;
    public $placeholder;
    public $col;
    public $required;

    public function __construct($label, $name, $placeholder = '', $col = '', $required = false)
    {
        $this->label = $label;
        $this->name = $name;
        $this->placeholder = $placeholder;
        $this->col = $col;
        $this->required = $required;
    }

    public function render()
    {
        return view('components.filtro-input');
    }
}
