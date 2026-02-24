<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    use HasFactory;
     protected $fillable = [
        'data_hora',
        'cliente',
        'valor_total',
        'valor_desconto',
        'itens_pedido',
        'pagamento',
    ];
}
