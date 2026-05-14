@extends('layouts.layout-principal')
@section('title', 'Minha Coleção')
@section('content')
    <x-navbar />

    <div class="container py-4">

        <!-- Título -->
        <div class="mb-4">
            <h2 class="fw-bold">Minha Coleção</h2>
            <p class="text-muted mb-0">
                Acompanhe o progresso do álbum e gerencie suas repetidas
            </p>
        </div>

        <!-- Estatísticas -->
        <h4 class="section-title">Estatísticas</h4>

        <div class="row g-3 mb-5">

            <div class="col-md-3">
                <div class="card stat-card shadow-sm">
                    <div class="card-body text-center">
                        <small class="text-muted">Possuídas</small>
                        <h2>{{ $total_possuido }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card stat-card shadow-sm">
                    <div class="card-body text-center">
                        <small class="text-muted">Total do Álbum</small>
                        <h2>{{ count($codigos_figurinhas) }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card stat-card shadow-sm">
                    <div class="card-body text-center">
                        <small class="text-muted">Preenchimento</small>
                        <h2>{{ round((count($inventario) / count($codigos_figurinhas)) * 100, 2) }}%</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card stat-card shadow-sm">
                    <div class="card-body text-center">
                        <small class="text-muted">Repetidas</small>
                        <h2>{{ $total_repetidas }}</h2>
                    </div>
                </div>
            </div>

        </div>

        <!-- Faltantes -->
        <h4 class="section-title">Figurinhas Faltantes</h4>

        <div class="accordion mb-5" id="accordionFaltantes">
            <!-- FWC -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                        data-bs-target="#faltantesFWC">
                        FWC
                    </button>
                </h2>

                <div id="faltantesFWC" class="accordion-collapse collapse show">
                    <div class="accordion-body">
                        <div class="faltantes-grid">

                            @for ($i = 1; $i <= 16; $i++)
                                @if (!in_array($i < 10 ? 'FWC0' . $i : 'FWC' . $i, $ja_tenho))
                                    <div class="card faltante-card border-danger text-danger">
                                        <div class="card-body p-2">{{ $i < 10 ? 'FWC0' . $i : 'FWC' . $i }}</div>
                                    </div>
                                @endif
                            @endfor

                        </div>
                    </div>
                </div>
            </div>
            @foreach ($codigos_paises as $codigo_pais)
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                            data-bs-target="#faltantes{{ $codigo_pais }}">
                            {{ $codigo_pais }}
                        </button>
                    </h2>
                    <div id="faltantes{{ $codigo_pais }}" class="accordion-collapse collapse show">
                        <div class="accordion-body">
                            <div class="faltantes-grid">
                                @for ($i = 1; $i <= 20; $i++)
                                    @if (!in_array($i < 10 ? $codigo_pais . '0' . $i : $codigo_pais . $i, $ja_tenho))
                                        <div class="card faltante-card border-danger text-danger">
                                            <div class="card-body p-2">
                                                {{ $i < 10 ? $codigo_pais . '0' . $i : $codigo_pais . $i }}</div>
                                        </div>
                                    @endif
                                @endfor
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faltantesCC">
                        Coca-Cola
                    </button>
                </h2>

                <div id="faltantesCC" class="accordion-collapse collapse show">
                    <div class="accordion-body">
                        <div class="faltantes-grid">
                            @for ($i = 1; $i <= 14; $i++)
                            @php($codigo = $i < 10 ? 'CC0' . $i : 'CC' . $i)
                                @if (!in_array($codigo, $ja_tenho))
                                    <div class="card faltante-card border-danger text-danger">
                                        <div class="card-body p-2">{{ $codigo }} - 
                                            @foreach($nomes_figurinhas as $nome_figurinha)
                                                @if($nome_figurinha['codigo'] === $codigo)
                                                    {{ $nome_figurinha['nome'] }}
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            @endfor

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Repetidas -->
        <h4 class="section-title">Figurinhas Repetidas</h4>
        <div class="card shadow-sm">
            <div class="card-body">

                
                @if(count($repetidas) === 0)
                <h1>Você não tem figurinhas repetidas</h1>
                @else
                
                <form action="{{ route('atualizar-repetidas') }}" method="post">
                    @csrf
                    <div class="table-responsive">
                        <table class="table align-middle">

                            <thead>
                                <tr>
                                    <th>Código</th>
                                    <th style="width: 180px;">Quantidade</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach ($repetidas as $repetida)
                                    <tr>
                                        <td><strong>{{ $repetida['codigo'] }}</strong></td>
                                        <td>
                                            <input type="hidden" name="ids[]" value="{{ $repetida['id'] }}">
                                            <input type="number" class="form-control" min="0" name="quantidades[]"
                                                value="{{ $repetida['quantidade'] }}">
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>

                        </table>
                    </div>

                    <div class="d-flex justify-content-end mt-3">
                        <button type="submit" class="btn btn-primary px-4">
                            Atualizar
                        </button>
                    </div>
                </form>
                        
                    @endif


            </div>
        </div>

    @endsection
