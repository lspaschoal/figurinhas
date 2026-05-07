@extends('layouts.layout-principal')
@section('title','Título da Página')
@section('content')
<a href="{{ route('logout') }}">Logout</a>
<h1>Hello World!</h1>
<p>Página principal</p>
@endsection