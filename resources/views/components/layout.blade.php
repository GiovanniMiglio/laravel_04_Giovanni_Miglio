<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
@vite(['resources/css/app.css', 'resources/css/style.css', 'resources/js/app.js'])
<title>Document</title>
</head>
<body>
<x-navbar />
{{ $slot }}
<footer class="mt-5 text-center text-muted small">
© 2025 Daily Bugle. Tutti i diritti riservati.
</footer>


</body>
</html>