<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FormularioTextArea extends Component
{
    public $label;
    public $name;
    public $value;
    public $placeholder;
    public $col;
    public $required;
    public $rows;
    public $icon;

    public function __construct(
        $label = '',
        $name = '',
        $value = '',
        $placeholder = '',
        $col = 'col-md-6',
        $required = false,
        $rows = 2,
        $icon = null
    ) {
        $this->label = $label;
        $this->name = $name;
        $this->value = old($name, $value);
        $this->placeholder = $placeholder ?: $label;
        $this->col = $col;
        $this->required = $required;
        $this->rows = $rows;
        $this->icon = $icon;
    }

    public function render(): View|Closure|string
    {
        return view('components.formulario-text-area');
    }
}
