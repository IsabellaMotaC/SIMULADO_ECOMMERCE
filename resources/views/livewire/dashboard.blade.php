<div>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    
    <!-- Bootstrap e ícones -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f8f9fa;
        }
        .card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 18px rgba(0,0,0,0.1);
        }
        .btn-custom {
            background-color: #0d6efd;
            color: white;
            font-weight: 500;
            border-radius: 8px;
        }
        .btn-custom:hover {
            background-color: #0b5ed7;
            color: white;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">Painel Principal</a>
            <div class="d-flex">
                <span class="text-white me-3">Olá, <strong>{{ Auth::user()->name }}</strong></span>
                <a href="{{ route('logout') }}" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Bem-vindo à Página Principal</h2>
            <p class="text-muted">Escolha uma das seções abaixo para acessar:</p>
        </div>

        <div class="row justify-content-center g-4">
            <div class="col-md-4">
                <div class="card border-primary shadow-sm">
                    <div class="card-body text-center">
                        <div class="mb-3 text-primary" style="font-size: 40px;">
                            <i class="bi bi-box-seam-fill"></i>
                        </div>
                        <h5 class="card-title fw-bold">Gestão de Produtos</h5>
                        <p class="text-muted">Acesse ou cadastre novos produtos.</p>
                        <div class="d-grid gap-2 mt-3">
                            <a href="{{ route('produtos.index') }}" class="btn btn-custom">
                                <i class="bi bi-list-ul"></i> Página de Produtos
                            </a>
                            <a href="{{ route('produtos.create') }}" class="btn btn-outline-primary">
                                <i class="bi bi-plus-circle"></i> Cadastro de Produto
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-success shadow-sm">
                    <div class="card-body text-center">
                        <div class="mb-3 text-success" style="font-size: 40px;">
                            <i class="bi bi-clipboard-data-fill"></i>
                        </div>
                        <h5 class="card-title fw-bold">Gestão de Estoque</h5>
                        <p class="text-muted">Gerencie e registre movimentações de estoque.</p>
                        <div class="d-grid gap-2 mt-3">
                            <a href="{{ route('movimentacoes.index') }}" class="btn btn-custom">
                                <i class="bi bi-archive"></i> Página de Estoque
                            </a>
                            <a href="{{ route('movimentacoes.create') }}" class="btn btn-outline-success">
                                <i class="bi bi-plus-circle"></i> Cadastro de Estoque
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
</div>
