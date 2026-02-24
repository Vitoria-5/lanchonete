<?php

namespace App\Livewire;

use App\Models\Cliente;
use Livewire\Component;
use PhpParser\Node\Expr\FuncCall;

class CadastroClienteEdit extends Component
{
    public $clienteId;
    public $nome;
    public $endereco;
    public $telefone;
    public $cpf;
    public $email;
    public $senha;
    public $mensagem = '';

    public function mount($clienteId)
    {
        $cliente = Cliente::find($clienteId);
        if ($cliente) {
            $this->clienteId = $cliente->id;
            $this->nome = $cliente->nome;
            $this->endereco = $cliente->endereco;
            $this->telefone = $cliente->telefone;
            $this->cpf = $cliente->cpf;
            $this->email = $cliente->email;
            $this->senha = $cliente->senha;
        }
    }

    public function atualizarCliente()
    {
        if (!$this->nome || !$this->endereco || !$this->telefone || !$this->cpf || !$this->email || !$this->senha) {
            $this->mensagem = 'Preencha todos os campos!';
            return;
        }

        $cliente = Cliente::find($this->clienteId);
        if ($cliente) {
            $cliente->update([
                'nome' => $this->nome,
                'endereco' => $this->endereco,
                'telefone' => $this->telefone,
                'cpf' => $this->cpf,
                'email' => $this->email,
                'senha' => $this->senha,


            ]);
            $this->mensagem = 'Cliente cadastrado com sucesso!';
        }
    }
    public function render()
    {
        return view('livewire.cadastro-cliente-edit');
    }
}
