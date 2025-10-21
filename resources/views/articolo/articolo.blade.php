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

        <!-- Articolo -->
        <div class="row">
            <div class="col-md-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h1 class="card-title text-uppercase text-danger">{{ $articolo['titolo'] }}</h1>
                        <h5 class="card-subtitle mb-3 text-muted">{{ $articolo['sottotitolo'] }}</h5>
                        <p class="card-text">{{ $articolo['contenuto'] }}</p>
                        <p class="text-end text-muted small">Autore: {{ $articolo['autore'] }}</p>
                        <a href="{{ route('articoli') }}" class="btn btn-outline-secondary mt-3">← Torna agli articoli</a>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <x-sidebar />
        </div>
    </div>
</x-layout>