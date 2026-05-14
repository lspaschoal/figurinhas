<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class TabelaInventario extends Component
{
    public $dados;

    public function __construct($dados)
    {
        $this->dados = $dados;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.tabela-inventario');
    }
}
