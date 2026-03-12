<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Helpdesk</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

    <div class="container py-5">

        <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">

    <h2 class="fw-bold">📋 Listas de Chamados</h2>

    <a href="{{ route('user.create') }}" class="btn btn-primary">
        ➕ Novo Chamado
            </a>

        </div>

        @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

        @endif


        <div class="card shadow">

            <div class="card-body">

                <table class="table table-striped table-hover">

                    <thead class="table-dark">

                        <tr>
                            <th>ID</th>
                            <th>Assunto</th>
                            <th>Solicitante</th>
                            <th>Email</th>
                            <th>Prioridade</th>
                            <th>Ações</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($users as $user)

                        <tr>

                            <td>{{ $user->id }}</td>

                            <td>{{ $user->assunto }}</td>

                            <td>{{ $user->name }}</td>

                            <td>{{ $user->email_solicitante }}</td>

                            <td>

                                @if($user->prioridade == 'alta')
                                <span class="badge bg-danger">Alta</span>

                                @elseif($user->prioridade == 'media')
                                <span class="badge bg-warning text-dark">Média</span>

                                @else
                                <span class="badge bg-success">Baixa</span>
                                @endif

                            </td>

                            <td>

                                <a href="{{ route('user.show', $user->id) }}" class="btn btn-info btn-sm">
                                    Visualizar
                                </a>

                                <a href="{{ route('user.edit', $user->id) }}" class="btn btn-warning btn-sm">
                                    Editar
                                </a>

                                <a href="{{ route('user.destroy', $user->id) }}"
                                    class="btn btn-danger btn-sm"

                                    onclick="event.preventDefault();
if(confirm('Deseja realmente excluir?')){
document.getElementById('delete-form-{{ $user->id }}').submit();
}">
                                    Excluir
                                </a>

                                <form id="delete-form-{{ $user->id }}"
                                    action="{{ route('user.destroy', $user->id) }}"
                                    method="POST"
                                    style="display:none">

                                    @csrf
                                    @method('DELETE')

                                </form>

                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="6" class="text-center">
                                Nenhum chamado cadastrado
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</body>

</html>

</html>