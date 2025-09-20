<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Livro extends Model
{
    use HasFactory;

    protected $primaryKey = 'idLivro';

    protected $fillable = [
        'titulo',
        'autor',
        'ano',
    ];

    public function emprestimos()
    {
        return $this->hasMany(Emprestimo::class, 'Livro_idLivro');
    }
}