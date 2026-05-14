@extends('layouts.layout-principal')
@section('title', 'Adicionar Figurinhas')
@section('content')

    <x-navbar />

    <div class="container py-4">
        <h2 class="mb-4 fw-bold">Adicionar Figurinhas</h2>
        <form action="{{ route('adicionar-figurinhas') }}" method="post">
            @csrf
            <!-- Barra sticky -->
            <div class="sticky-bar shadow-sm rounded p-3 mb-4">
                <div class="row g-3 align-items-center">
                    <div class="col-lg-7">
                        <input type="text" id="inputCodigos" name="codigos_figurinhas" class="form-control"
                            placeholder="Digite códigos separados por vírgula (ex: BRA01, USA03)"
                            value="{{ old('codigos_figurinhas') }}" />
                        @error('codigos_figurinhas')
                            <div class="alert alert-danger mt-2 py-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-lg-2">
                        <div class="contador">
                            Selecionadas: <strong id="contador">0</strong>
                        </div>
                    </div>
                    <div class="col-lg-3 d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary w-50" id="limpar">
                            Limpar
                        </button>

                        <button type="submit" class="btn btn-primary w-50">
                            Adicionar
                        </button>
                    </div>
                </div>
            </div>

            <!-- Tabela de adicionadas -->
            @if (!empty($adicionadas))
                <table class="table table-striped text-center">
                    <thead>
                        <tr>
                            <th scope="col">Adicionadas</th>
                            <th scope="col">Novas</th>
                            <th scope="col">Repetidas</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th scope="row">{{ count($adicionadas['novas']) + count($adicionadas['repetidas']) }}</th>
                            <td>
                                {{ count($adicionadas['novas']) }}

                            </td>
                            <td>
                                {{ count($adicionadas['repetidas']) }}

                            </td>
                        </tr>
                        <tr>
                            <th scope="row"></th>
                            <td>
                                <ul class="list-group">
                                    @foreach ($adicionadas['novas'] as $nova)
                                        <li class="list-group-item">{{ $nova }}</li>
                                    @endforeach
                                </ul>
                            </td>
                            <td>
                                <ul class="list-group">
                                    @foreach ($adicionadas['repetidas'] as $repetida)
                                        <li class="list-group-item">{{ $repetida }}</li>
                                    @endforeach
                                </ul>
                            </td>
                        </tr>
                    </tbody>
                </table>
            @endif

            <!-- Accordion -->
            <div class="accordion" id="accordionFigurinhas"></div>
        </form>
    </div>



    <script>
        const paises = [
            "MEX",
            "RSA",
            "KOR",
            "CZE",
            "CAN",
            "BIH",
            "QAT",
            "SUI",
            "BRA",
            "MAR",
            "HAI",
            "SCO",
            "USA",
            "PAR",
            "AUS",
            "TUR",
            "GER",
            "CUW",
            "CIV",
            "ECU",
            "NED",
            "JPN",
            "SWE",
            "TUN",
            "BEL",
            "EGY",
            "IRN",
            "NZL",
            "ESP",
            "CPV",
            "KSA",
            "URU",
            "FRA",
            "SEN",
            "IRQ",
            "NOR",
            "ARG",
            "ALG",
            "AUT",
            "JOR",
            "POR",
            "COD",
            "UZB",
            "COL",
            "ENG",
            "CRO",
            "GHA",
            "PAN",
        ];
        const nomes_coca_cola = {
            'CC01': 'Lamine Yamal',
            'CC02': 'Joshua Kimmich',
            'CC03': 'Harry Kane',
            'CC04': 'Santiago Gimenez',
            'CC05': 'Joško Gvardiol',
            'CC06': 'Federico Valverde',
            'CC07': 'Jefferson Lerma',
            'CC08': 'Enner Valencia',
            'CC09': 'Gabriel Magalhães',
            'CC10': 'Virgil van Dijk',
            'CC11': 'Alphonso Davies',
            'CC12': 'Emiliano Martínez',
            'CC13': 'Raúl Jiménez',
            'CC14': 'Lautaro Martínez'    
        }
        const input = document.getElementById("inputCodigos");
        const contador = document.getElementById("contador");

        function gerarAcordion(codigo, quantidade, show) {
            let acordion = `<div class="accordion-item">
            <h2 class="accordion-header">
              <button
                type="button"
                class="accordion-button px-4${show ? "" : " collapsed"}"
                data-bs-toggle="collapse"
                data-bs-target="#${codigo.toLowerCase()}"
              >
                ${codigo}
              </button>
            </h2>
            <div
              id="${codigo.toLowerCase()}"
              class="accordion-collapse collapse ${show ? "show" : ""}"
              data-bs-parent="#accordionFigurinhas"
            >
              <div class="accordion-body">
                <div class="figurinhas-grid" id="grid-${codigo.toLowerCase()}">`;

            for (let i = 1; i <= quantidade; i++) {
                const numero = String(i).padStart(2, "0");
                const data_codigo = `${codigo}${numero}`;

                const div = document.createElement("div");

                acordion += `
                <div>
                    <button
                        type="button"
                        class="btn btn-outline-primary figurinha-btn"
                        data-codigo="${data_codigo}">
                        ${data_codigo}${codigo === 'CC' ? ` - ${nomes_coca_cola[data_codigo]}` : ''}
                        <span class="badge bg-secondary ms-1 contador-local">0</span>
                    </button>
                </div>
            `;
            }

            acordion += `</div>
              </div>
            </div>
          </div>`;
            return acordion;
        }

        function criarFigurinhas() {
            const accordion = document.getElementById('accordionFigurinhas');
            let html = '';
            html += gerarAcordion('FWC', 19, true);
            paises.forEach(pais => {
                html += gerarAcordion(pais, 20, false);
            });
            html += gerarAcordion('CC', 14, false);
            accordion.innerHTML = html;
            adicionarEventos();
            atualizarContador();
        }

        function obterCodigos() {
            return input.value
                .split(",")
                .map((c) => c.trim().toUpperCase())
                .filter(Boolean);
        }

        function atualizarContador() {
            contador.textContent = obterCodigos().length;
            atualizarBadges();
        }

        function adicionarCodigo(codigo) {
            const codigos = obterCodigos();
            codigos.push(codigo);

            input.value = codigos.join(", ");
            atualizarContador();
        }

        function atualizarBadges() {
            const codigos = obterCodigos();

            document.querySelectorAll(".figurinha-btn").forEach((btn) => {
                const codigo = btn.dataset.codigo;
                const qtd = codigos.filter((c) => c === codigo).length;

                const badge = btn.querySelector(".contador-local");
                badge.textContent = qtd;

                if (qtd > 0) {
                    btn.classList.remove("btn-outline-primary");
                    btn.classList.add("btn-primary");
                } else {
                    btn.classList.remove("btn-primary");
                    btn.classList.add("btn-outline-primary");
                }
            });
        }

        function adicionarEventos() {
            document.querySelectorAll(".figurinha-btn").forEach((btn) => {
                btn.addEventListener("click", function() {
                    adicionarCodigo(this.dataset.codigo);
                });
            });

            input.addEventListener("input", atualizarContador);
        }

        document.getElementById("limpar").addEventListener("click", function() {
            input.value = "";
            atualizarContador();
        });

        criarFigurinhas();
    </script>
@endsection
