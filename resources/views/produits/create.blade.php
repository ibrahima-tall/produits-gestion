@extends('layouts.app')

@section('content')
<div class="container mt-4" style="max-width:600px">
    <h2 class="mb-4">Nouveau produit</h2>

    <form action="{{ route('produits.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nom *</label>
            <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
                   value="{{ old('nom') }}">
            @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Prix (FCFA) *</label>
            <input type="number" step="0.01" name="prix"
                   class="form-control @error('prix') is-invalid @enderror"
                   value="{{ old('prix') }}">
            @error('prix') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Catégorie</label>
            <select name="categorie" class="form-select">
                <option value="">-- Choisir --</option>
                <option value="Électronique">Électronique</option>
                <option value="Vêtements">Vêtements</option>
                <option value="Alimentation">Alimentation</option>
                <option value="Autre">Autre</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Détails</label>
            <textarea name="details" class="form-control" rows="3">{{ old('details') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Image * (jpg/png, max 2Mo)</label>
            <input type="file" name="image"
                   class="form-control @error('image') is-invalid @enderror">
            @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="{{ route('produits.index') }}" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>
@endsection