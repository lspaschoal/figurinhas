<nav class="navbar navbar-expand-lg navbar-dark navbar-custom p-3">
  <div class="container-fluid">

    <!-- Lado esquerdo -->
    <div class="d-flex align-items-center">

      <!-- Logo -->
      <a class="navbar-brand me-4" href="{{ route('home') }}">
        <img src="{{ asset('assets/img/favicon.png') }}" alt="Logo" width="40" height="40">
      </a>

      <!-- Links -->
      <ul class="navbar-nav d-flex flex-row gap-3">
        <li class="nav-item">
          <a class="nav-link" href="{{ route('home')}}">Minha Coleção</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('adicionar-figurinhas')}}">Adicionar Figurinhas</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('testar-figurinhas')}}">Testar Figurinhas</a>
        </li>
      </ul>

    </div>

    <!-- Lado direito -->
    <div class="ms-auto">
      <a href="{{ route('logout') }}" class="btn">Logout</a>
    </div>

  </div>
</nav>