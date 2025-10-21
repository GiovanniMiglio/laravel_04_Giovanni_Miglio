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

        <!-- Sezione contatti -->
        <div class="row">
            <div class="col-md-8">
                <h1 class="text-danger mb-4">Contatti</h1>
                <p class="lead">Hai una notizia da segnalare? Vuoi inviarci una foto o un suggerimento?</p>
                <p>Scrivici al nostro indirizzo redazionale o compila il modulo qui sotto.</p>

                <ul class="list-unstyled mt-4">
                    <li><strong>Email:</strong> redazione@dailybugle.com</li>
                    <li><strong>Telefono:</strong> +1 212-555-0199</li>
                    <li><strong>Indirizzo:</strong> 175 5th Avenue, New York, NY</li>
                </ul>

                <a href="{{ route('home') }}" class="btn btn-outline-secondary mt-4">← Torna alla Home</a>
            </div>

            <!-- Sidebar -->
            <x-sidebar />
        </div>
    </div>
</x-layout>