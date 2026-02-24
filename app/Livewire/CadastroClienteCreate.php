<?php

namespace App\Livewire;

use App\Models\Cliente;
use Livewire\Component;

class CadastroClienteCreate extends Component
{
    public $nome;
    public $endereco;
    public $telefone;
    public $cpf;
    public $email;
    public $senha;
    public $mensagem = '';

    public function salvarCliente()
    {

        if (!$this->nome || !$this->endereco || !$this->telefone || !$this->cpf || !$this->email || !$this->senha) {
            $this->mensagem = 'Preencha todos os campos!';
            return;
        }

        if (Cliente::where('cpf', $this->cpf)->existis()) {
            $this->mensagem = 'CPF já cadastrado!';
            return;
        }

        if (Cliente::where('email', $this->email)->existis()) {
            $this->mensagem = 'Email já cadastrado!';
            return;
        }



        Cliente::create([
            'nome' => $this->nome,
            'endereco' => $this->endereco,
            'telefone' => $this->telefone,
            'cpf' => $this->cpf,
            'email' => $this->email,
            'senha' => $this->senha,
        ]);
    }
    public function render()
    {
        return view('livewire.cadastro-cliente-create');
    }
}
