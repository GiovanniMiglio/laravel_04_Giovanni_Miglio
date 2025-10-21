<x-layout>
    <div class="container py-4">
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light mb-5 border-bottom pb-3">
            <div class="container-fluid">
                <a class="navbar-brand fw-bold text-danger" href="{{ route('home') }}">Daily Bugle</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home') ? 'active fw-bold' : '' }}" href="{{ route('home') }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('articoli') ? 'active fw-bold' : '' }}" href="{{ route('articoli') }}">Articoli</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('contatti') ? 'active fw-bold' : '' }}" href="{{ route('contatti') }}">Contatti</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Titolo pagina -->
        <header class="mb-4">
            <h1 class="display-5 fw-bold text-uppercase text-danger">Tutti gli Articoli</h1>
            <p class="lead text-muted">Ultime notizie dal Daily Bugle</p>
        </header>

        <div class="row">
            <!-- Lista articoli -->
            <div class="col-md-8">
                @foreach($articoli as $articolo)
                    <div class="card mb-4 shadow-sm">
                        <div class="card-body">
                            <h2 class="card-title text-uppercase text-danger">{{ $articolo['titolo'] }}</h2>
                            <h6 class="card-subtitle mb-2 text-muted">{{ $articolo['sottotitolo'] }}</h6>
                            <p class="card-text">{{ Str::limit($articolo['contenuto'], 120) }}</p>
                            <p class="text-end text-muted small">Autore: {{ $articolo['autore'] }}</p>
                            <a href="{{ route('articolo', $articolo['id']) }}" class="btn btn-outline-danger">Leggi tutto</a>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Sidebar -->
            <x-sidebar />
        </div>
    </div>
</x-layout>