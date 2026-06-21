@extends("formulaire")
@section('pageFormulaire')
    <h1>la liste des posts</h1>
    <a href="create" class="btn btn-warning mb-4">Creer</a>
    <table  class="table table-striped-columns">
        <thead>
            <tr>
                <th>Titre</th>
                <th>Contenu</th>
                <th>Categorie</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($post as $posts)
            <tr>
                <td>{{$posts->titre}}</td>
                <td>{{$posts->contenu}}</td>
                <td>{{$posts->categorie}}</td>
                <td>
                    <a href="" class="btn btn-secondary">modifier</a>
                    <button class="btn btn-danger" onclick="return confirm('voulez vous surimer')">suprimer</button>
                </td>
            </tr>
            @endforeach

        </tbody>

    </table>
@endsection