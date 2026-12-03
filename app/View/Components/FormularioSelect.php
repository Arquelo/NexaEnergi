<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FormularioSelect extends Component
{
    public $label;
    public $name;
    public $value;
    public $placeholder;
    public $col;
    public $required;
    public $icon;

    public function __construct(
        $label = '',
        $name = '',
        $value = '',
        $placeholder = 'Seleccione una opción...',
        $col = 'col-md-6',
        $required = false,
        $icon = null
    ) {
        $this->label = $label;
        $this->name = $name;
        $this->value = old($name, $value);
        $this->placeholder = $placeholder;
        $this->col = $col;
        $this->required = $required;
        $this->icon = $icon;
    }

    public function render(): View|Closure|string
    {
        return view('components.formulario-select');
    }
}
