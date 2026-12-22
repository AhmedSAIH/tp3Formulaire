<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un produit</title>
</head>
<body>
<h1>Ajouter un nouveau produit</h1>
<p><a href="{{ route('produits.index') }}">Retour a la liste</a></p>
<form action="{{ route('produits.store') }}" method="POST">
    @csrf  
    <p>
        <label>Nom du produit :</label><br>
        <input type="text" name="nom" value="{{ old('nom') }}">
        @error('nom') <br><span style="color: red;">{{ $message }}</span> @enderror
    </p>
    <p>
        <label>Categorie :</label><br>
        <input type="text" name="categorie" value="{{ old('categorie') }}">
        @error('categorie') <br><span style="color: red;">{{ $message }}</span> @enderror
    </p>
    <p>
        <label>Prix (DH) :</label><br>
        <input type="number" step="0.01" name="prix" value="{{ old('prix') }}">
        @error('prix') <br><span style="color: red;">{{ $message }}</span> @enderror
    </p>
    <p>
        <label>Statut :</label><br>
        <select name="statut">
            <option value="Disponible" {{ old('statut') === 'Disponible' ? 'selected' : '' }}>Disponible</option>
            <option value="Rupture" {{ old('statut') === 'Rupture' ? 'selected' : '' }}>Rupture</option>
        </select>
        @error('statut') <br><span style="color: red;">{{ $message }}</span> @enderror
    </p>
    <button type="submit">Enregistrer</button>
</form>
</body>
</html>
