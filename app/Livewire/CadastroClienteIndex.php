<?php

namespace App\Livewire;

use App\Models\Cliente;
use Livewire\Component;

class CadastroClienteIndex extends Component
{
    public $clientes;
    public function mount()
    {
        $this->clientes = Cliente::all();
    }

    public function excluirCliente($clienteId)
    {
        Cliente::find($clienteId)->delete();
        $this->clientes = Cliente::all();
    }

    public function render()
    {
        return view('livewire.cadastro-cliente-index');
    }
}
