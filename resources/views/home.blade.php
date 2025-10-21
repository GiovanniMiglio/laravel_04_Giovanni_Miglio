<x-layout>


<div class="container py-4">
<header class="mb-5 border-bottom pb-3">
<h1 class="display-4 fw-bold text-uppercase text-danger">Daily Bugle</h1>
<p class="lead text-muted">“If it bleeds, it leads.”</p>
</header>

<div class="row">
<!-- Articolo principale -->
<div class="col-md-8">
<div class="card mb-4 shadow-sm">
<img src="{{ asset('/media/spidey.jpg') }}" class="card-img-top" alt="Articolo principale">
<div class="card-body">
<h2 class="card-title text-uppercase">Spider-Man: Eroe o Minaccia?</h2>
<p class="card-text">Il vigilante mascherato è stato avvistato di nuovo tra i grattacieli di Manhattan. La polizia indaga su possibili legami con recenti incidenti.</p>
<a href="{{ route('articolo', ['id' => 1]) }}" class="btn btn-outline-danger">Leggi tutto</a>
</div>
</div>
</div>
<x-sidebar />

</div>
</x-layout>