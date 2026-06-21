<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un article</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow-lg border-0 rounded-4 p-4" style="width: 500px;">
        <div class="card-body">
            <h2 class="text-center mb-4 text-primary">Créer un article</h2>
            @if(session('success'))
                <p class="bg-primary">{{session('success')}}</p>
            @endif
            <form action="/store" method="post">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold">Titre</label>
                    <input type="text"  name="titre" class="form-control form-control-lg" placeholder="Entrez le titre">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Contenu </label>
                    <textarea  name="contenu"  class="form-control" rows="5"placeholder="Écrivez votre contenu..."></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Catégorie </label>
                    <input  type="text" name="categorie" class="form-control form-control-lg" placeholder="Ex: Categorie">
                </div>
                <button class="btn btn-primary w-100 btn-lg rounded-pill mb-4">Créer</button>
                <a href="/liste" class="btn btn-warning w-100 btn-lg rounded-pill">Liste</a>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>