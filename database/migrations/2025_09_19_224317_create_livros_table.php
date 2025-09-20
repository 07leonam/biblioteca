<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('livros', function (Blueprint $table) {
        $table->id('idLivro');
        $table->string('titulo', 100);
        $table->string('autor', 100);
        $table->integer('ano');
        $table->timestamps();
    });
}

};
