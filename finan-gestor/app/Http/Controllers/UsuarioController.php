<?php

namespace App\Http\Controllers;

use App\Model\UsuariosModel;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function index()
    {
        return response()->json(UsuariosModel::all());
    }

    public function store(Request $request)
    {
        $usuario = UsuariosModel::create([
            'nome' => $request->nome,
            'email' => $request->email,
            'login' => $request->login,
            'data_nascimento' => $request->data_nascimento,
            'senha' => Hash::make($request->password),
        ]);

        return response()->json($usuario, 201);
    }

    public function show($id)
    {
        return response()->json(UsuariosModel::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $usuario = UsuariosModel::findOrFail($id);
        $usuario->update($request->all());
        return response()->json($usuario, 200);
    }

    public function deactivate($id)
    {
        $usuario = UsuariosModel::findOrFail($id);
        $usuario->status = 0;
        $usuario->save();
        return response()->json(null, 200);
    }

    public function activate($id)
    {
        $usuario = UsuariosModel::findOrFail($id);
        $usuario->status = 1;
        $usuario->save();
        return response()->json(null, 200);
    }
}