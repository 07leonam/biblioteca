<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    /**
     * Retorna uma lista de todos os usuários.
     */
    public function index()
    {
        $usuarios = Usuario::all();
        return response()->json($usuarios);
    }

    /**
     * Armazena um novo usuário no banco de dados.
     */
    public function store(Request $request)
    {
        // Valida os dados da requisição
        $request->validate([
            'nome' => 'required|string|max:100',
            'email' => 'required|string|email|unique:usuarios,email|max:100',
        ]);

        // Cria o usuário
        $usuario = Usuario::create($request->all());

        return response()->json($usuario, 201); // Retorna o usuário criado com status 201 (Created)
    }

    /**
     * Retorna os detalhes de um usuário específico.
     */
    public function show(Usuario $usuario)
    {
        return response()->json($usuario);
    }

    /**
     * Atualiza um usuário existente.
     */
    public function update(Request $request, Usuario $usuario)
    {
        // Valida os dados da requisição
        $request->validate([
            'nome' => 'string|max:100',
            // Valida o email, ignorando o próprio usuário na verificação de unicidade
            'email' => [
                'string',
                'email',
                'max:100',
                Rule::unique('usuarios', 'email')->ignore($usuario->idUsuario, 'idUsuario'),
            ],
        ]);

        // Atualiza o usuário
        $usuario->update($request->all());

        return response()->json($usuario); // Retorna o usuário atualizado
    }

    /**
     * Remove um usuário do banco de dados.
     */
    public function destroy(Usuario $usuario)
    {
        $usuario->delete();

        return response()->json(null, 204); // Retorna um status 204 (No Content)
    }
}