@extends('layouts.app')

@section('content')
<div class="container mt-4" style="max-width:700px">
    <div class="card shadow-sm">
        <img src="{{ asset('storage/'.$produit->image) }}"
             class="card-img-top" style="height:200px;object-fit:contain;background:#f8f9fa">
        <div class="card-body">
            <h2 class="card-title">{{ $produit->nom }}</h2>
            @if($produit->categorie)
                <span class="badge bg-secondary mb-2">{{ $produit->categorie }}</span>
            @endif
            <p class="text-success fs-4 fw-bold">{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</p>
            <p class="text-muted">{{ $produit->details ?? 'Aucun détail disponible.' }}</p>
        </div>
        <div class="card-footer d-flex gap-2">
            <a href="{{ route('produits.edit', $produit) }}" class="btn btn-warning">Modifier</a>
            <form action="{{ route('produits.destroy', $produit) }}" method="POST">
                @csrf @method('DELETE')
                <button class="btn btn-danger"
                    onclick="return confirm('Supprimer ce produit ?')">Supprimer</button>
            </form>
            <a href="{{ route('produits.index') }}" class="btn btn-secondary">Retour</a>
        </div>
    </div>
</div>
@endsection