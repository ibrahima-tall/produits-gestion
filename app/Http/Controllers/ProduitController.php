<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProduitController extends Controller
{
    public function index()
    {
        $produits = Produit::paginate(6);
        return view('produits.index', compact('produits'));
    }

    public function create()
    {
        return view('produits.create');
    }

    public function store(Request $request)
    {
        $request->validate([
    'nom'       => 'required|string|max:255',
    'prix'      => 'required|numeric|min:0',
    'details'   => 'nullable|string',
    'image'     => 'required|file|max:2048',
    'categorie' => 'nullable|string',
        ]);

        $path = $request->file('image')->store('produits', 'public');

        Produit::create([
            'nom'       => $request->nom,
            'prix'      => $request->prix,
            'details'   => $request->details,
            'image'     => $path,
            'categorie' => $request->categorie,
        ]);

        return redirect()->route('produits.index')
                         ->with('success', 'Produit créé avec succès !');
    }

    public function show(Produit $produit)
    {
        return view('produits.show', compact('produit'));
    }

    public function edit(Produit $produit)
    {
        return view('produits.edit', compact('produit'));
    }

    public function update(Request $request, Produit $produit)
    {
        $request->validate([
            'nom'     => 'required|string|max:255',
            'prix'    => 'required|numeric|min:0',
            'details' => 'nullable|string',
           
            'categorie' => 'nullable|string',
        ]);

        $data = [
            'nom'       => $request->nom,
            'prix'      => $request->prix,
            'details'   => $request->details,
            'categorie' => $request->categorie,
        ];

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($produit->image);
            $data['image'] = $request->file('image')->store('produits', 'public');
        }

        $produit->update($data);

        return redirect()->route('produits.index')
                         ->with('success', 'Produit modifié avec succès !');
    }

    public function destroy(Produit $produit)
    {
        Storage::disk('public')->delete($produit->image);
        $produit->delete();

        return redirect()->route('produits.index')
                         ->with('success', 'Produit supprimé avec succès !');
    }
}