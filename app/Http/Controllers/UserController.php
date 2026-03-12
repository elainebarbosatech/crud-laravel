<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;

use App\Models\{
  AberturaChamado,
  User
};



use Symfony\Component\HttpFoundation\Request;

class UserController extends Controller
{
  public function index()
  {
    // Recuperar os registros do banco dados
    $users = AberturaChamado::orderByDesc('id')->get();

    // Carregar uma view
    return view('users.index', ['users' => $users]);
  }

  public function show(AberturaChamado $user)
  {

    return view('users.show', ['user' => $user]);
  }


  public function create()
  {
    return view('users.create');
  }

  public function store(UserRequest $request)
{
    $dados = $request->validated();

    AberturaChamado::create($dados);

    return redirect()->route('user.name')
        ->with('success', 'Usuário cadastrado com sucesso!');
}


  public function edit($id)
{
    $user = AberturaChamado::findOrFail($id);

    return view('users.edit', compact('user'));
}

  public function update(UserRequest $request, AberturaChamado $user)
  {
    $request->validated();

    $user->update([
      'assunto' => $request->assunto,
      'name' => $request->name,
      'email_solicitante' => $request->email_solicitante,
      'prioridade' => $request->prioridade,
      'descricao' => $request->descricao,
    ]);

    return redirect()->route('user.show', $user->id)
      ->with('success', 'Chamado editado com sucesso!');
  }
  public function destroy(AberturaChamado $user)
  {
    //Apagar o registro
    $user->delete();


    //Redirecionar o usuário, enviar a mensagem de sucesso!
    return redirect()->route('user.name')->with('success', 'Usuário excluído com sucesso');
  }
}
