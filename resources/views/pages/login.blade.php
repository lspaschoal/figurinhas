@extends('layouts.layout-principal')
@section('title', 'Login')
@section('content')
<div class="container d-flex align-items-center justify-content-center min-vh-100">
    <div class="row w-100">
        <div class="col-md-6 col-lg-4 mx-auto">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-5">
                    <img src="{{ asset('assets/img/logo.png') }}" alt="Logotipo" class="img img-fluid">
                    {{-- <h1 class="card-title text-center mb-4 fw-bold">Login</h1> --}}

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            Login e senha são obrigatórios
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('invalid_login'))
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <i class="bi bi-info-circle-fill"></i>
                            {{ session('invalid_login') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('authenticate') }}" method="post" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="input_login" class="form-label fw-semibold">Usuário</label>
                            <input 
                                type="text" 
                                name="login" 
                                id="input_login" 
                                class="form-control form-control-lg @error('login') is-invalid @enderror"
                                placeholder="Digite seu usuário"
                                required
                            >
                            @error('login')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="input_password" class="form-label fw-semibold ">Senha</label>
                            <input 
                                type="password" 
                                name="password" 
                                id="input_password" 
                                class="form-control form-control-lg @error('password') is-invalid @enderror"
                                placeholder="Digite sua senha"
                                required
                            >
                            @error('password')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100 fw-semibold rounded-3 mb-3">
                            ENTRAR
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
