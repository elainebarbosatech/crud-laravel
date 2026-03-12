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
            Voltar
        </a>

        <div class="row justify-content-center">

            <div class="col-md-7">

                <div class="card shadow">

                    <div class="card-header bg-warning">

                        <h5 class="mb-0">
                            Editar chamado
                        </h5>

                    </div>

                    <div class="card-body">

                        <form action="{{ route('user.update', ['user' => $user->id]) }}" method="POST">

                            @csrf
                            @method('PUT')

                            <div class="mb-3">

                                <label class="form-label">Assunto</label>

                                <input
                                    type="text"
                                    name="assunto"
                                    class="form-control"
                                    value="{{ old('assunto',$user->assunto) }}">

                            </div>

                            <div class="mb-3">
                                <!--NOME DO SOLICITANTE -->
                                <label class="form-label">Nome do solicitante</label>

                                <input
                                    type="text"
                                    name="name"
                                    class="form-control"
                                    value="{{ old('name', $user->name) }}"
                                    </div>

                                <div class="mb-3">
                                     <!--E-MAIL -->
                                    <label class="form-label">Email</label>

                                    <input
                                        type="email"
                                        name="email_solicitante"
                                        class="form-control"
                                        value="{{ old('email_solicitante', $user->email_solicitante) }}"

                                        </div>

                                    <div class="mb-3">

                                        <label class="form-label">Prioridade</label>

                                        <select name="prioridade" class="form-select">

                                            <option value="baixa">Baixa</option>
                                            <option value="media">Média</option>
                                            <option value="alta">Alta</option>

                                        </select>

                                    </div>

                                    <div class="mb-4">

                                        <label class="form-label">Descrição</label>

                                        <textarea
                                            name="descricao"
                                            class="form-control"
                                            rows="4">{{ old('descricao', $user->descricao) }}</textarea>
                                    </div>

                                    <button class="btn btn-success">
                                        Salvar alterações
                                    </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</body>

</html>