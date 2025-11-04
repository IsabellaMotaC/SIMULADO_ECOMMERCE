<div>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
                <i class="bi bi-box-seam"></i> Painel Principal
            </a>
            <div class="d-flex">
                <span class="text-white me-3">Olá, <strong>{{ Auth::user()->name }}</strong></span>
                <a href="{{ route('logout') }}" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <!-- Conteúdo principal -->
    <div class="container py-5">

        <div class="text-center mb-4">
            <h2 class="fw-bold text-primary">
                <i class="bi bi-pencil-square"></i> Editar Produto
            </h2>
            <p class="text-muted">Atualize as informações do produto abaixo e clique em "Salvar Alterações".</p>
        </div>

        <!-- Mensagem de sucesso -->
        @if (session()->has('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Formulário de edição -->
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <form wire:submit.prevent="update">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nome do Produto</label>
                        <input type="text" wire:model="nome" class="form-control @error('nome') is-invalid @enderror" placeholder="Ex: Teclado Mecânico RGB">
                        @error('nome') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Descrição</label>
                        <textarea wire:model="descricao" class="form-control @error('descricao') is-invalid @enderror" rows="3" placeholder="Breve descrição do produto"></textarea>
                        @error('descricao') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Preço (R$)</label>
                            <input type="number" step="0.01" wire:model="preco" class="form-control @error('preco') is-invalid @enderror" placeholder="0,00">
                            @error('preco') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Quantidade</label>
                            <input type="number" wire:model="quantidade" class="form-control @error('quantidade') is-invalid @enderror" placeholder="Ex: 10">
                            @error('quantidade') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Quantidade Mínima</label>
                            <input type="number" wire:model="quantidade_minima" class="form-control @error('quantidade_minima') is-invalid @enderror" placeholder="Ex: 2">
                            @error('quantidade_minima') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('produtos.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left-circle"></i> Voltar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Salvar Alterações
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS (opcional) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</div>
