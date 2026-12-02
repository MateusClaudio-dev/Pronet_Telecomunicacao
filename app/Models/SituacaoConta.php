<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SituacaoConta extends Model
{
    use HasFactory;

    // Indica o nome da tabela
    protected $table = 'situacoes_contas';

    // Indica quais colunas podem ser cadastradas
    protected $fillable = ['nome', 'cor'];

    // Define a relação 1:N com o modelo Conta
    // Uma (1) conta pode ter muitas (N) situações
    // Uma (1) situação pode ter muitas (N) contas. Por isso hasMany
    public function contas()
    {
        return $this->hasMany(Conta::class);
    }
}
