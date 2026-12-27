<?php

namespace App\Http\Controllers;

use App\Models\Comentario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComentarioController extends Controller
{

    public function index($id)
    {
        $comentarios = Comentario::with('user:id,nome')
            ->where('filme_id', $id)
            ->latest()
            ->get();

        return response()->json($comentarios);
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'id' => 'required|string',
            'texto' => 'required|string|max:1000',
        ]);

        Comentario::create([
            'texto' => $dados['texto'],
            'user_id' => Auth::id(),
            'filme_id' => $dados['id'],
        ]);

        return response()->json([
            'status' => 'ok',
            'mensagem' => 'Comentário enviado!',
        ]);
    }

    public function edit($id, Request $request)
    {
        $comentario = Comentario::find($id);
        $user_id = Auth::user()->id;

        if ($user_id != $comentario->user_id) {
            return response()->json(['erro' => '401', 'msg' => 'não autorizado']);
        }
        if (!$comentario) {
            return response()->json(['erro' => '404', 'msg' => 'não encontrado']);
        }

        $comentario->texto = $request->input('texto');

        $comentario->save();
        return response()->json(['message' => 'Comentário atualizado com sucesso!']);

    }

    public function delete($id)
    {

        $comentario = Comentario::find($id);
        $user_id = Auth::user()->id;

        if ($user_id != $comentario->user_id) {
            return response()->json(['erro' => '401', 'msg' => 'não autorizado']);
        }
        if (!$comentario) {
            return response()->json(['erro' => '404', 'msg' => 'não encontrado']);
        }

        $comentario->delete();
        return response()->json(['message' => 'Comentario deletado com sucesso!']);
    }

}