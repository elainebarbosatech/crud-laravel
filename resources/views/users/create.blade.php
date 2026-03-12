<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Helpdesk</title>
</head>

<body>

    </button>

    <a href="{{ route('user.name') }}" class="btn btn-secondary">
        Visualizar Lista
    </a>
    </div>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <body class="bg-light">

        <div class="container py-5">

            <!-- Cabeçalho -->
            <div class="d-flex align-items-center mb-5 border-bottom pb-3">

                <img src="https://static.vecteezy.com/system/resources/thumbnails/006/446/198/small/customer-support-gradient-linear-icon-call-center-help-desk-client-assistance-online-shopping-thin-line-color-symbol-modern-style-pictogram-isolated-outline-drawing-vector.jpg"
                    width="80"
                    class="me-3">

                <div>
                    <h2 class="fw-bold text-primary mb-0">
                        Sistema de Gestão de Chamados
                    </h2>


                </div>

            </div>

            <!-- Card -->
            <div class="row justify-content-center">

                <div class="col-md-7">

                    <div class="card shadow">

                        <div class="card-header bg-primary text-white">

                            <h5 class="mb-0">
                                Abertura de chamado
                            </h5>

                        </div>

                        <div class="card-body">

                            <form action="{{route('user-store')}}" method="POST">

                                @csrf
                                @method('POST')

                                <div class="mb-3">
                                    <label class="form-label">Assunto</label>
                                    <input type="text" name="assunto" class="form-control">


                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Nome do solicitante</label>
                                    <input type="text" name="name" class="form-control">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">E-mail do solicitante</label>
                                    <input type="email" name="email_solicitante" class="form-control">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Prioridade</label>

                                    <select name="prioridade" class="form-select">
                                        <option value="" selected disabled hidden>Selecione</option>

                                        <option value="baixa">Baixa</option>
                                        <option value="media">Média</option>
                                        <option value="alta">Alta</option>
                                    </select>
                                </div>

                                <div class="mb-4">

                                    <label class="form-label">
                                        Descrição da solicitação
                                    </label>

                                    <textarea
                                        name="descricao"
                                        class="form-control"
                                        rows="4"></textarea>

                                </div>

                                <div class="d-grid">

                                    <button class="btn btn-success">

                                        Abrir chamado

                                    </button>

                                </div>

                            </form>
                            @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif

                        </div>

                    </div>

                </div>

            </div>

        </div>



    </body>

</html>