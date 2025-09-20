<?php

namespace App\Http\Controllers;

use App\Models\Livro;
use Illuminate\Http\Request;

class LivroController extends Controller
{
    /**
     * Retorna uma lista de todos os livros.
     */
    public function index()
    {
        $livros = Livro::all();
        return response()->json($livros);
    }

    /**
     * Armazena um novo livro no banco de dados.
     */
    public function store(Request $request)
    {
        // Valida os dados da requisição
        $request->validate([
            'titulo' => 'required|string|max:255',
            'autor' => 'required|string|max:255',
            'ano' => 'required|integer|min:1000|max:2100',
        ]);

        // Cria o livro
        $livro = Livro::create($request->all());

        return response()->json($livro, 201); // Retorna o livro criado com status 201 (Created)
    }

    /**
     * Retorna os detalhes de um livro específico.
     */
    public function show(Livro $livro)
    {
        return response()->json($livro);
    }

    /**
     * Atualiza um livro existente.
     */
    public function update(Request $request, Livro $livro)
    {
        // Valida os dados da requisição
        $request->validate([
            'titulo' => 'string|max:255',
            'autor' => 'string|max:255',
            'ano' => 'integer|min:1000|max:2100',
        ]);

        // Atualiza o livro
        $livro->update($request->all());

        return response()->json($livro); // Retorna o livro atualizado
    }

    /**
     * Remove um livro do banco de dados.
     */
    public function destroy(Livro $livro)
    {
        $livro->delete();

        return response()->json(null, 204); // Retorna um status 204 (No Content)
    }
}