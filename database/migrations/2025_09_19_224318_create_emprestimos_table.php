<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('emprestimos', function (Blueprint $table) {
        $table->id('idEmprestimo');
        $table->date('data_retirada');
        $table->date('data_devolucao');
        
        // Chaves estrangeiras
        $table->unsignedBigInteger('Livro_idLivro');
        $table->unsignedBigInteger('Usuario_idUsuario');

        $table->foreign('Livro_idLivro')->references('idLivro')->on('livros')->onDelete('cascade');
        $table->foreign('Usuario_idUsuario')->references('idUsuario')->on('usuarios')->onDelete('cascade');

        $table->timestamps();
    });
}

    };
