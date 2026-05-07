@extends('layouts.layout-principal')
@section('title', 'Login')
@section('content')
    <form action="{{ route('authenticate') }}" method="post">
        @csrf
        <div>
            <label for="input_login" id="label_login" class="">Usuário:</label>
            <input type="text" name="login" id="input_login" class="">
        </div>
        <div>
            <label for="input_password" id="label_password" class="">Senha:</label>
            <input type="password" name="password" id="input_password" class="">
        </div>
        <div class="">
            <button type="submit" class="">ENTRAR</button>
        </div>
    </form>
    @if (session('invalid_login'))
        <div class="">
            {{ session('invalid_login') }}
        </div>
    @endif
@endsection
