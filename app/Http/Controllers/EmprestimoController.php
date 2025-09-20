<?php

namespace App\Http\Controllers;

use App\Models\Emprestimo;
use App\Models\Livro;
use App\Models\Usuario;
use Illuminate\Http\Request;

class EmprestimoController extends Controller
{
    /**
     * Retorna uma lista de todos os empréstimos.
     */
    public function index()
    {
        // Carrega os relacionamentos para evitar N+1 query problem
        $emprestimos = Emprestimo::with(['livro', 'usuario'])->get();
        return response()->json($emprestimos);
    }

    /**
     * Armazena um novo empréstimo no banco de dados.
     */
    public function store(Request $request)
    {
        // Valida os dados da requisição
        $request->validate([
            'data_retirada' => 'required|date',
            'data_devolucao' => 'required|date|after_or_equal:data_retirada',
            'Livro_idLivro' => 'required|exists:livros,idLivro',
            'Usuario_idUsuario' => 'required|exists:usuarios,idUsuario',
        ]);

        // Cria o empréstimo
        $emprestimo = Emprestimo::create($request->all());

        return response()->json($emprestimo, 201); // Retorna o empréstimo criado com status 201 (Created)
    }

    /**
     * Retorna os detalhes de um empréstimo específico.
     */
    public function show(Emprestimo $emprestimo)
    {
        // Carrega os relacionamentos do empréstimo
        return response()->json($emprestimo->load(['livro', 'usuario']));
    }

    /**
     * Atualiza um empréstimo existente.
     */
    public function update(Request $request, Emprestimo $emprestimo)
    {
        // Valida os dados da requisição
        $request->validate([
            'data_retirada' => 'date',
            'data_devolucao' => 'date|after_or_equal:data_retirada',
            'Livro_idLivro' => 'exists:livros,idLivro',
            'Usuario_idUsuario' => 'exists:usuarios,idUsuario',
        ]);

        // Atualiza o empréstimo
        $emprestimo->update($request->all());

        return response()->json($emprestimo); // Retorna o empréstimo atualizado
    }

    /**
     * Remove um empréstimo do banco de dados.
     */
    public function destroy(Emprestimo $emprestimo)
    {
        $emprestimo->delete();

        return response()->json(null, 204); // Retorna um status 204 (No Content)
    }
}