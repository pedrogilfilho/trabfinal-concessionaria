@extends('layout')

@section('title', 'Gerenciar Carros')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h1 class="page-title">Catálogo de Carros</h1>
    </div>
    <div class="col-md-4 text-end">
        @auth
            <a href="{{ route('carros.create') }}" class="btn btn-primary btn-lg">
                <i class="bi bi-plus-circle"></i> Novo Carro
            </a>
        @else
            <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
                Fazer Login
            </a>
        @endauth
    </div>
</div>

@if ($carros->count() > 0)
    <div class="row">
        @foreach ($carros as $carro)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100">
                    @if ($carro->imagem_path)
                        <img src="{{ asset('storage/' . $carro->imagem_path) }}" 
                             alt="{{ $carro->marca }} {{ $carro->modelo }}" 
                             class="carro-image">
                    @else
                        <div class="carro-image bg-secondary d-flex align-items-center justify-content-center">
                            <span class="text-white">Sem Imagem</span>
                        </div>
                    @endif
                    
                    <div class="card-body">
                        <h5 class="card-title">{{ $carro->marca }} {{ $carro->modelo }}</h5>
                        <p class="card-text text-muted">
                            <strong>Ano:</strong> {{ $carro->ano }}<br>
                            <strong>Preço:</strong> R$ {{ number_format($carro->preco / 100, 2, ',', '.') }}
                        </p>
                        @if ($carro->descricao)
                            <p class="card-text small">{{ Str::limit($carro->descricao, 100) }}</p>
                        @endif
                    </div>
                    
                    <div class="card-footer bg-white border-top">
                        <div class="btn-group w-100" role="group">
                            <a href="{{ route('carros.show', $carro) }}" class="btn btn-sm btn-info">
                                Ver Detalhes
                            </a>
                            @auth
                                <a href="{{ route('carros.edit', $carro) }}" class="btn btn-sm btn-warning">
                                    Editar
                                </a>
                                <form method="POST" action="{{ route('carros.destroy', $carro) }}" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" 
                                            onclick="return confirm('Tem certeza que deseja deletar este carro?')">
                                        Deletar
                                    </button>
                                </form>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Paginação -->
    <div class="row mt-4">
        <div class="col-12">
            {{ $carros->links() }}
        </div>
    </div>
@else
    <div class="alert alert-info text-center py-5">
        <h4>Nenhum carro cadastrado</h4>
        <p>Comece adicionando um novo carro ao catálogo.</p>
        @auth
            <a href="{{ route('carros.create') }}" class="btn btn-primary">
                Adicionar Primeiro Carro
            </a>
        @else
            <a href="{{ route('login') }}" class="btn btn-primary">
                Fazer Login
            </a>
        @endauth
    </div>
@endif
@endsection
