@extends('layouts.app')

@section('content')
<div class="container py-5">
    
    <div class="mb-4">
        <h2 class="fw-bold mb-1 page-title">
            <i class="bi bi-shop me-2"></i>Bou<span>tique</span>
        </h2>
        <p class="page-subtitle text-muted">Découvrez tous nos produits</p>
    </div>

    {{-- Filtres catégories --}}
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('boutique') }}"
           class="btn rounded-pill px-4 {{ !request('categorie') ? 'btn-danger' : 'btn-outline-secondary' }}"
           style="font-size:13px">Toutes</a>
        
        @foreach($categories as $cat)
            <a href="{{ route('boutique', ['categorie' => $cat]) }}"
               class="btn rounded-pill px-4 {{ request('categorie') == $cat ? 'btn-danger' : 'btn-outline-secondary' }}"
               style="font-size:13px">{{ $cat }}</a>
        @endforeach
    </div>

    {{-- Grille produits --}}
    <div class="row row-cols-1 row-cols-md-4 g-4">
        @forelse($produits as $p)
        <div class="col">
            <div class="card border-0 shadow-sm h-100" style="border-radius:16px;overflow:hidden;transition:transform 0.2s"
                 onmouseover="this.style.transform='translateY(-5px)'"
                 onmouseout="this.style.transform='translateY(0)'">
                
                <div style="overflow:hidden;height:180px; position: relative;">
                    {{-- DEBUG : Affichage de l'URL générée --}}
                    <div style="position: absolute; top: 0; background: rgba(255,255,255,0.8); width: 100%; z-index: 10;">
                        <code class="text-danger" style="font-size: 9px; word-break: break-all;">
                            {{ asset('storage/'.$p->image) }}
                        </code>
                    </div>

                    <img src="{{ asset('storage/'.$p->image) }}"
                         alt="{{ $p->nom }}"
                         style="width:100%;height:180px;object-fit:cover;transition:transform 0.3s"
                         onmouseover="this.style.transform='scale(1.05)'"
                         onmouseout="this.style.transform='scale(1)'">
                </div>

                <div class="card-body">
                    @if($p->categorie)
                        <span class="badge rounded-pill mb-2 px-3" style="background:#e8f0fe;color:#0f3460;font-size:11px">
                            {{ $p->categorie }}
                        </span>
                    @endif
                    <h6 class="fw-bold mb-1" style="color:#1a1a2e">{{ $p->nom }}</h6>
                    <p class="text-muted mb-2" style="font-size:12px">{{ Str::limit($p->details, 50) }}</p>
                    <div class="fw-bold" style="color:#e94560;font-size:16px">
                        {{ number_format($p->prix, 0, ',', ' ') }} FCFA
                    </div>
                </div>

                <div class="card-footer border-0 bg-white pb-3 px-3">
                    <a href="{{ route('produits.show', $p) }}"
                       class="btn w-100 rounded-pill fw-500"
                       style="background:linear-gradient(135deg,#e94560,#c62a47);color:#fff;border:none;font-weight:500">
                        <i class="bi bi-eye me-2"></i>Voir le produit
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5 text-muted">
            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
            Aucun produit dans cette catégorie.
        </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $produits->links() }}
    </div>

</div>
@endsection