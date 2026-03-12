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

        <!-- Cabeçalho -->

        <div class="d-flex align-items-center mb-4 border-bottom pb-3">

           
            <img src="https://static.vecteezy.com/system/resources/thumbnails/006/446/198/small/customer-support-gradient-linear-icon-call-center-help-desk-client-assistance-online-shopping-thin-line-color-symbol-modern-style-pictogram-isolated-outline-drawing-vector.jpg"
                width="80"
                class="me-3">

            <div>

                <h2 class="fw-bold text-primary mb-0">
                     Sistema de Gestão de Chamados
                </h2>

                

            </div>

        </div>

        <a href="{{route('user.name')}}" class="btn btn-secondary mb-4">
            Voltar para lista
        </a>

        <div class="row justify-content-center">

            <div class="col-md-7">

                <div class="card shadow">

                    <div class="card-header bg-primary text-white">

                        <h5 class="mb-0">
                            Detalhes do chamado
                        </h5>

                    </div>

                    <div class="card-body">

                        <p><strong>ID:</strong> {{ $user->id }}</p>

                        <p><strong>Assunto:</strong> {{ $user->assunto }}</p>

                        <p><strong>Solicitante:</strong> {{ $user->name }}</p>

                        <p><strong>Email:</strong> {{ $user->email_solicitante }}</p>

                        <p>
                            <strong>Prioridade:</strong>

                            <span class="badge bg-secondary">
                                {{ $user->prioridade }}
                            </span>

                        </p>

                        <p>

                            <strong>Descrição:</strong>

                            <br>

                            {{ $user->descricao }}

                        </p>

                        <a href="{{route('user.edit',['user'=>$user->id])}}" class="btn btn-warning">
                            Editar chamado
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</body>

</html>