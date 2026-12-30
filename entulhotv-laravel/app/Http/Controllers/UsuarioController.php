<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Auth;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function login(Request $request)
    {
        $nome = $request->input('name');
        $senha = $request->input('password');

        if (!$nome || !$senha) {
            return response()->json(['message' => 'Preencha todos os campos.'], 400);
        }

        $usuario = Usuario::where('nome', $nome)->first();

        if ($usuario && $senha === $usuario->senha) {
            auth()->login($usuario);

            if ($request->hasSession()) {
                $request->session()->regenerate();
            }

            return redirect('/home')->with('usuario', $usuario);
        }

        return response()->json(['message' => 'Infos erradas!', 'data' => $usuario]);

    }

    public function register(Request $request)
    {
        $nome = $request->input('name');
        $email = $request->input('email');
        $senha = $request->input('password');

        if (!$nome || !$email || !$senha) {
            return response()->json(['message' => 'Preencha todos os campos.'], 400);
        }

        if (Usuario::where('email', $email)->exists()) {
            return response()->json(['message' => 'O e-mail informado já está em uso.'], 400);
        }

        if (Usuario::where('nome', $nome)->exists()) {
            return response()->json(['message' => 'O nome de usuário informado já está em uso.'], 400);
        }

        $usuario = Usuario::create([
            'nome' => $nome,
            'email' => $email,
            'senha' => $senha,
        ]);

        auth()->login($usuario);

        return redirect('/home')->with('usuario', $usuario);
    }

    public function edit(Request $request)
    {

        $dados = $request->validate([
            'nome' => 'required',
            'email' => 'required',
        ]);

        $nome = $request->input('nome');
        $email = $request->input('email');
        $id = Auth::user()->id;

        $usuario = Usuario::find($id);
        $usuario->update(['nome' => $nome, 'email' => $email]);

    }

    public function delete()
    {
        $id = Auth::user()->id;
        $user = Usuario::findOrFail($id);
        $user->delete();
        Auth::logout();

        return view('login.login');

    }

    public function logout()
    {
        Auth::logout();
        return view('login.login');
    }
}