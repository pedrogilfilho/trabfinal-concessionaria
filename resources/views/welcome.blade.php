@extends('layout')

@section('title', 'Bem-vindo')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="jumbotron bg-light p-5 rounded-lg mt-5">
            <h1 class="display-4">🚗 Bem-vindo à Concessionária Gil</h1>
            <p class="lead">Sistema de Gerenciamento de Catálogo de Veículos</p>
            <hr class="my-4">
            <p>Explore nosso catálogo de carros de qualidade e encontre o veículo perfeito para você.</p>
            
            <div class="mt-4">
                <a href="{{ route('carros.index') }}" class="btn btn-primary btn-lg me-2">
                    Ver Catálogo
                </a>
                @guest
                    <a href="{{ route('login') }}" class="btn btn-success btn-lg me-2">
                        Fazer Login
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-info btn-lg">
                        Registrar
                    </a>
                @endguest
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title">📋 CRUD Completo</h5>
                        <p class="card-text">Criar, ler, atualizar e deletar carros de forma simples e intuitiva.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title">🖼️ Upload de Imagens</h5>
                        <p class="card-text">Adicione imagens em PNG ou JPG para cada veículo do catálogo.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title">🔐 Autenticação Segura</h5>
                        <p class="card-text">Login e registro seguro com gerenciamento de sessão.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title">💾 Banco de Dados</h5>
                        <p class="card-text">MySQL relacional para armazenar todos os dados de forma segura.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title">🍪 Cookies</h5>
                        <p class="card-text">Rastreamento de última marca acessada para melhor experiência.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title">✅ Validações</h5>
                        <p class="card-text">Validação completa de dados com mensagens de erro claras.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
