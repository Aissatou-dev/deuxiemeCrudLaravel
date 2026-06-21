<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100 bg-light">
<header class="bg-primary shadow-lg">
    <nav class="d-flex justify-content-center gap-4 py-4">
        <a href="#" class="btn btn-success btn-lg rounded-pill px-4">Accueil</a>
        <a href="#" class="btn btn-secondary btn-lg rounded-pill px-4">Contact</a>
        <a href="#" class="btn btn-danger btn-lg rounded-pill px-4">À propos</a>
    </nav>
</header>
<main>
    @yield("pageFormulaire")
</main>
<footer class="bg-dark text-white text-center py-4 mt-auto shadow">
    <p class="mb-0 fs-5">&copy; 2026 - Pied de page</p>
</footer>
</body>
</html>
