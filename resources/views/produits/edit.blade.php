@extends('layouts.app')

@section('content')
<div class="container mt-4" style="max-width:600px">
    <h2 class="mb-4">Modifier le produit</h2>

    <form action="{{ route('produits.update', $produit) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nom *</label>
            <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
                   value="{{ old('nom', $produit->nom) }}">
            @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Prix (FCFA) *</label>
            <input type="number" step="0.01" name="prix"
                   class="form-control @error('prix') is-invalid @enderror"
                   value="{{ old('prix', $produit->prix) }}">
            @error('prix') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Catégorie</label>
            <select name="categorie" class="form-select">
                <option value="">-- Choisir --</option>
                @foreach(['Électronique','Vêtements','Alimentation','Autre'] as $cat)
                    <option value="{{ $cat }}" {{ $produit->categorie == $cat ? 'selected' : '' }}>
                        {{ $cat }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Détails</label>
            <textarea name="details" class="form-control" rows="3">{{ old('details', $produit->details) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Nouvelle image (laisser vide pour garder l'actuelle)</label>
            <input type="file" name="image"
                   class="form-control @error('image') is-invalid @enderror">
            @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="mt-2">
                <img src="{{ asset('storage/'.$produit->image) }}"
                     style="height:80px;object-fit:cover;border-radius:6px">
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-warning">Mettre à jour</button>
            <a href="{{ route('produits.index') }}" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>
@endsection