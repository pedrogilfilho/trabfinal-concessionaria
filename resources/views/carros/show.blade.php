@extends('layout')

@section('title', $carro->marca . ' ' . $carro->modelo)

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h1 class="page-title">{{ $carro->marca }} {{ $carro->modelo }}</h1>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('carros.index') }}" class="btn btn-secondary">
            ← Voltar para Catálogo
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        @if ($carro->imagem_path)
            <img src="{{ asset('storage/' . $carro->imagem_path) }}" 
                 alt="{{ $carro->marca }} {{ $carro->modelo }}" 
                 class="img-fluid rounded">
        @else
            <div class="bg-secondary rounded d-flex align-items-center justify-content-center" 
                 style="height: 400px;">
                <span class="text-white fs-5">Sem Imagem</span>
            </div>
        @endif
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Informações do Veículo</h5>

                <div class="mb-3">
                    <label class="form-label text-muted">Marca</label>
                    <p class="fs-5 fw-bold">{{ $carro->marca }}</p>
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted">Modelo</label>
                    <p class="fs-5 fw-bold">{{ $carro->modelo }}</p>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label text-muted">Ano</label>
                            <p class="fs-5 fw-bold">{{ $carro->ano }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label text-muted">Preço</label>
                            <p class="fs-5 fw-bold text-success">R$ {{ number_format($carro->preco / 100, 2, ',', '.') }}</p>
                        </div>
                    </div>
                </div>

                @if ($carro->descricao)
                    <div class="mb-3">
                        <label class="form-label text-muted">Descrição</label>
                        <p>{{ $carro->descricao }}</p>
                    </div>
                @endif

                <div class="mb-3 text-muted small">
                    <p>Criado em: {{ $carro->created_at->format('d/m/Y H:i') }}</p>
                    <p>Atualizado em: {{ $carro->updated_at->format('d/m/Y H:i') }}</p>
                </div>

                @auth
                    <div class="d-flex gap-2">
                        <a href="{{ route('carros.edit', $carro) }}" class="btn btn-warning">
                            ✏️ Editar
                        </a>
                        <form method="POST" action="{{ route('carros.destroy', $carro) }}" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" 
                                    onclick="return confirm('Tem certeza que deseja deletar este carro?')">
                                🗑️ Deletar
                            </button>
                        </form>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
