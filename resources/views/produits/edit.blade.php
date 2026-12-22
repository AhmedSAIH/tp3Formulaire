<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier le produit #{{ $produit['id'] }}</title>
</head>
<body>
<h1>Modifier le produit : {{ $produit['nom'] }}</h1>
<p><a href="{{ route('produits.index') }}">Retour a la liste</a></p>
<form action="{{ route('produits.update', $produit['id']) }}" method="POST">
    @csrf
    @method('PUT')
    <p>
        <label>Nom du produit :</label><br>
        <input type="text" name="nom" value="{{ old('nom', $produit['nom']) }}">
        @error('nom') <br><span style="color: red;">{{ $message }}</span> @enderror
    </p>
    <p>
        <label>Categorie :</label><br>
        <input type="text" name="categorie" value="{{ old('categorie', $produit['categorie']) }}">
        @error('categorie') <br><span style="color: red;">{{ $message }}</span> @enderror
    </p>
    <p>
        <label>Prix (DH) :</label><br>
        <input type="number" step="0.01" name="prix" value="{{ old('prix', $produit['prix']) }}">
        @error('prix') <br><span style="color: red;">{{ $message }}</span> @enderror
    </p>
    <p>
        <label>Statut :</label><br>
        <select name="statut">
            <option value="Disponible" {{ old('statut', $produit['statut']) === 'Disponible' ? 'selected' : '' }}>Disponible</option>
            <option value="Rupture" {{ old('statut', $produit['statut']) === 'Rupture' ? 'selected' : '' }}>Rupture</option>
        </select>
        @error('statut') <br><span style="color: red;">{{ $message }}</span> @enderror
    </p>
    <button type="submit">Mettre a jour</button>
</form>
</body>
</html>
