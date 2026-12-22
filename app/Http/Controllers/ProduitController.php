<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProduitController extends Controller
{
    private function getProduits(): array
    {
        if (! session()->has('produits')) {
            session(['produits' => [
                1 => ['id' => 1, 'nom' => 'Clavier Mecanique', 'categorie' => 'Peripheriques', 'prix' => 450, 'statut' => 'Disponible'],
                2 => ['id' => 2, 'nom' => 'Ecran 24 pouces', 'categorie' => 'Moniteurs', 'prix' => 1600, 'statut' => 'Disponible'],
                3 => ['id' => 3, 'nom' => 'Souris Sans Fil', 'categorie' => 'Peripheriques', 'prix' => 180, 'statut' => 'Rupture'],
            ]]);
        }

        return session('produits');
    }

    public function index(): View
    {
        return view('produits.index', ['produits' => $this->getProduits()]);
    }

    public function create(): View
    {
        return view('produits.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $donnees = $request->validate([
            'nom' => 'required|string|min:3|max:100',
            'categorie' => 'required|string|min:2',
            'prix' => 'required|numeric|gt:0',
            'statut' => 'required|in:Disponible,Rupture',
        ]);

        $produits = $this->getProduits();
        $nouvelId = empty($produits) ? 1 : max(array_keys($produits)) + 1;
        $produits[$nouvelId] = [
            'id' => $nouvelId,
            'nom' => $donnees['nom'],
            'categorie' => $donnees['categorie'],
            'prix' => (float) $donnees['prix'],
            'statut' => $donnees['statut'],
        ];

        session(['produits' => $produits]);

        return redirect()->route('produits.index')
            ->with('success', 'Produit ajoute avec succes.');
    }

    public function edit(int $id): View
    {
        $produits = $this->getProduits();
        abort_unless(isset($produits[$id]), 404);

        return view('produits.edit', ['produit' => $produits[$id]]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $produits = $this->getProduits();
        abort_unless(isset($produits[$id]), 404);

        $donnees = $request->validate([
            'nom' => 'required|string|min:3|max:100',
            'categorie' => 'required|string|min:2',
            'prix' => 'required|numeric|gt:0',
            'statut' => 'required|in:Disponible,Rupture',
        ]);

        $produits[$id] = [
            'id' => $id,
            'nom' => $donnees['nom'],
            'categorie' => $donnees['categorie'],
            'prix' => (float) $donnees['prix'],
            'statut' => $donnees['statut'],
        ];

        session(['produits' => $produits]);

        return redirect()->route('produits.index')
            ->with('success', 'Produit modifie avec succes (PUT).');
    }

    public function updateStatut(int $id): RedirectResponse
    {
        $produits = $this->getProduits();
        abort_unless(isset($produits[$id]), 404);

        $produits[$id]['statut'] = ($produits[$id]['statut'] === 'Disponible')
            ? 'Rupture'
            : 'Disponible';

        session(['produits' => $produits]);

        return redirect()->route('produits.index')
            ->with('success', 'Statut mis a jour via PATCH.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $produits = $this->getProduits();
        unset($produits[$id]);

        session(['produits' => $produits]);

        return redirect()->route('produits.index')
            ->with('success', 'Produit supprime avec succes (DELETE).');
    }
}
