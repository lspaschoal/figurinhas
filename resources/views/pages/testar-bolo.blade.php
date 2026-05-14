@extends('layouts.layout-principal')
@section('title', 'Testar Figurinhas')
@section('content')

    <x-navbar />

    <div class="container py-4">
        <h2 class="mb-4 fw-bold">Testar Figurinhas</h2>
        <form action="{{ route('testar-figurinhas-post') }}" method="post">
            @csrf
            <!-- Barra sticky -->
            <div class="sticky-bar shadow-sm rounded p-3 mb-4">
                <div class="row g-3 align-items-center">
                    <div class="col-lg-9">
                        <input type="text" id="inputCodigos" name="codigos_figurinhas" class="form-control"
                            placeholder="Digite códigos separados por vírgula (ex: BRA01, USA03)"
                            value="{{ old('codigos_figurinhas') }}" />
                        @error('codigos_figurinhas')
                            <div class="alert alert-danger mt-2 py-2">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-lg-3 d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary w-50" id="limpar">
                            Limpar
                        </button>

                        <button type="submit" class="btn btn-primary w-50">
                            Testar
                        </button>
                    </div>
                </div>
            </div>

            <!-- Tabela de adicionadas -->
            @if (!empty($codigos_figurinhas))
                <table class="table table-striped text-center">
                    <thead>
                        <tr>
                            <th scope="col">Novas</th>
                            <th scope="col">Repetidas</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                @if (!empty($novas))
                                    @foreach ($novas as $nova)
                                        <div>{{ $nova }}</div>
                                    @endforeach
                                @endif
                            </td>
                            <td>
                                @if (!empty($ja_tenho))
                                    @foreach ($ja_tenho as $repetida)
                                        <div>{{ $repetida }}</div>
                                    @endforeach
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
            @endif
        </form>
    </div>

@endsection
