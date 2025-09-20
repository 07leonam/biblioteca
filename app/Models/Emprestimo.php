<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Emprestimo extends Model
{
    use HasFactory;

    protected $primaryKey = 'idEmprestimo';

    protected $fillable = [
        'data_retirada',
        'data_devolucao',
        'Livro_idLivro',
        'Usuario_idUsuario',
    ];

    public function livro()
    {
        return $this->belongsTo(Livro::class, 'Livro_idLivro');
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'Usuario_idUsuario');
    }
}