@extends('layout')

@section('title', 'Editar Carro')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <h1 class="page-title">Editar Carro</h1>

        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('carros.update', $carro) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="marca" class="form-label">Marca <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('marca') is-invalid @enderror" 
                               id="marca" name="marca" value="{{ old('marca', $carro->marca) }}" required>
                        @error('marca')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="modelo" class="form-label">Modelo <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('modelo') is-invalid @enderror" 
                               id="modelo" name="modelo" value="{{ old('modelo', $carro->modelo) }}" required>
                        @error('modelo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="ano" class="form-label">Ano <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('ano') is-invalid @enderror" 
                                       id="ano" name="ano" value="{{ old('ano', $carro->ano) }}" 
                                       min="1900" max="{{ date('Y') }}" required>
                                @error('ano')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="preco" class="form-label">Preço (R$) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('preco') is-invalid @enderror" 
                                       id="preco" name="preco" value="{{ old('preco', $carro->preco) }}" 
                                       min="0" step="0.01" required>
                                @error('preco')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="descricao" class="form-label">Descrição</label>
                        <textarea class="form-control @error('descricao') is-invalid @enderror" 
                                  id="descricao" name="descricao" rows="4">{{ old('descricao', $carro->descricao) }}</textarea>
                        @error('descricao')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="imagem" class="form-label">Imagem (PNG ou JPG, máx 5MB)</label>
                        
                        @if ($carro->imagem_path)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $carro->imagem_path) }}" 
                                     alt="{{ $carro->marca }}" class="img-thumbnail" style="max-width: 200px;">
                                <p class="small text-muted mt-2">Imagem atual</p>
                            </div>
                        @endif

                        <input type="file" class="form-control @error('imagem') is-invalid @enderror" 
                               id="imagem" name="imagem" accept="image/png,image/jpeg">
                        @error('imagem')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">Deixe em branco para manter a imagem atual</small>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-check-circle"></i> Atualizar Carro
                        </button>
                        <a href="{{ route('carros.index') }}" class="btn btn-secondary btn-lg">
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
