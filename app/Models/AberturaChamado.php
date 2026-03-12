<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AberturaChamado extends Model
{
    protected $table = 'abertura_chamados';

    protected $fillable = [
        'assunto',
        'name',
        'email_solicitante',
        'prioridade',
        'descricao'
    ];
}