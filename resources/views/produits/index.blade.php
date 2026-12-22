<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des produits - CRUD Laravel</title>
</head>
<body>
<h1>Liste des produits</h1>
@if (session('success'))
    <p style="color: green;"><strong>{{ session('success') }}</strong></p>
@endif
<p><a href="{{ route('produits.create') }}">+ Ajouter un nouveau produit</a></p>
<table border="1" cellpadding="8" cellspacing="0">
    <thead>
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Categorie</th>
        <th>Prix (DH)</th>
        <th>Statut</th>
        <th>Changer statut</th>
        <th>Actions CRUD</th>
    </tr>
    </thead>
    <tbody>
    @forelse ($produits as $produit)
        <tr>
            <td>{{ $produit['id'] }}</td>
            <td>{{ $produit['nom'] }}</td>
            <td>{{ $produit['categorie'] }}</td>
            <td>{{ $produit['prix'] }}</td>
            <td><strong>{{ $produit['statut'] }}</strong></td>
            <td>
                <form action="{{ route('produits.patchStatut', $produit['id']) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit">Basculer statut</button>
                </form>
            </td>
            <td>
                <a href="{{ route('produits.edit', $produit['id']) }}">Modifier</a> |
                <form action="{{ route('produits.destroy', $produit['id']) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Confirmer la suppression ?')">Supprimer</button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="7">Aucun produit enregistre.</td>
        </tr>
    @endforelse
    </tbody>
</table>
</body>
</html>
