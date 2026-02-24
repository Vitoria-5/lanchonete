<?php

use App\Livewire\CadastroClienteCreate;
use App\Livewire\CadastroClienteEdit;
use App\Livewire\CadastroClienteIndex;
use Illuminate\Support\Facades\Route;

Route::get('/cadastro-cliente', CadastroClienteCreate::class);

Route::get('/editar-cliente/{clienteId}', CadastroClienteEdit::class);

Route::get('/clientes', CadastroClienteIndex::class);
