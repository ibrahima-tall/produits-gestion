@extends('layouts.app')

@section('content')
<div class="container">

   {{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1 page-title">
            <i class="bi bi-speedometer2 me-2"></i>Dashboard <span>Admin</span>
        </h2>
        <p class="page-subtitle mb-0">Gérez vos produits et catégories</p>
    </div>
    <a href="{{ route('produits.create') }}" class="btn btn-danger rounded-pill px-4 shadow">
        <i class="bi bi-plus-lg me-2"></i>Nouveau produit
    </a>
</div>

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-left:4px solid #e94560 !important;border-radius:12px">
                <div class="card-body d-flex align-items-center gap-3">
                    <div style="width:50px;height:50px;background:#ffeef1;border-radius:12px;display:flex;align-items:center;justify-content:center">
                        <i class="bi bi-box-seam fs-4" style="color:#e94560"></i>
                    </div>
                    <div>
                        <div class="text-muted" style="font-size:13px">Total produits</div>
                        <div class="fw-bold fs-4" style="color:#1a1a2e">{{ $produits->total() }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-left:4px solid #0f3460 !important;border-radius:12px">
                <div class="card-body d-flex align-items-center gap-3">
                    <div style="width:50px;height:50px;background:#e8f0fe;border-radius:12px;display:flex;align-items:center;justify-content:center">
                        <i class="bi bi-tags fs-4" style="color:#0f3460"></i>
                    </div>
                    <div>
                        <div class="text-muted" style="font-size:13px">Catégories</div>
                        <div class="fw-bold fs-4" style="color:#1a1a2e">
                            {{ \App\Models\Produit::distinct()->whereNotNull('categorie')->count('categorie') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-left:4px solid #00b894 !important;border-radius:12px">
                <div class="card-body d-flex align-items-center gap-3">
                    <div style="width:50px;height:50px;background:#e8faf5;border-radius:12px;display:flex;align-items:center;justify-content:center">
                        <i class="bi bi-person-check fs-4" style="color:#00b894"></i>
                    </div>
                    <div>
                        <div class="text-muted" style="font-size:13px">Connecté en tant que</div>
                        <div class="fw-bold" style="color:#1a1a2e;font-size:15px">{{ Auth::user()->name }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Alert --}}
    @if(session('success'))
        <div class="alert border-0 shadow-sm mb-4" style="background:#e8faf5;color:#00b894;border-radius:12px">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        </div>
    @endif

    {{-- Produits --}}
    <div class="card border-0 shadow-sm" style="border-radius:16px">
        <div class="card-header border-0 py-3 px-4" style="background:#fff;border-radius:16px 16px 0 0">
            <h5 class="mb-0 fw-bold" style="color:#1a1a2e">
                <i class="bi bi-list-ul me-2" style="color:#e94560"></i>Liste des produits
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background:#f8f9fa">
                        <tr>
                            <th class="px-4 py-3" style="font-size:13px;color:#6c757d;font-weight:600">IMAGE</th>
                            <th class="py-3" style="font-size:13px;color:#6c757d;font-weight:600">PRODUIT</th>
                            <th class="py-3" style="font-size:13px;color:#6c757d;font-weight:600">CATÉGORIE</th>
                            <th class="py-3" style="font-size:13px;color:#6c757d;font-weight:600">PRIX</th>
                            <th class="py-3 text-center" style="font-size:13px;color:#6c757d;font-weight:600">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($produits as $p)
                        <tr>
                            <td class="px-4">
                                <img src="{{ asset('storage/'.$p->image) }}"
                                     style="width:55px;height:55px;object-fit:cover;border-radius:10px;border:2px solid #f0f2f5">
                            </td>
                            <td>
                                <div class="fw-600" style="color:#1a1a2e;font-weight:600">{{ $p->nom }}</div>
                                <div class="text-muted" style="font-size:12px">{{ Str::limit($p->details, 40) }}</div>
                            </td>
                            <td>
                                @if($p->categorie)
                                    <span class="badge rounded-pill px-3 py-2" style="background:#e8f0fe;color:#0f3460;font-size:12px">
                                        {{ $p->categorie }}
                                    </span>
                                @else
                                    <span class="text-muted" style="font-size:12px">—</span>
                                @endif
                            </td>
                            <td>
                                <span class="fw-bold" style="color:#e94560">
                                    {{ number_format($p->prix, 0, ',', ' ') }} FCFA
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex gap-2 justify-content-center">
                                    <a href="{{ route('produits.show', $p) }}"
                                       class="btn btn-sm rounded-pill px-3"
                                       style="background:#e8f4fd;color:#0f3460;border:none">
                                        <i class="bi bi-eye me-1"></i>Voir
                                    </a>
                                    <a href="{{ route('produits.edit', $p) }}"
                                       class="btn btn-sm rounded-pill px-3"
                                       style="background:#fff8e1;color:#f59e0b;border:none">
                                        <i class="bi bi-pencil me-1"></i>Modifier
                                    </a>
                                    <form action="{{ route('produits.destroy', $p) }}" method="POST" class="m-0">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm rounded-pill px-3"
                                                style="background:#ffeef1;color:#e94560;border:none"
                                                onclick="return confirm('Supprimer ce produit ?')">
                                            <i class="bi bi-trash me-1"></i>Supprimer
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                Aucun produit. <a href="{{ route('produits.create') }}" style="color:#e94560">Créer le premier</a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($produits->hasPages())
        <div class="card-footer border-0 bg-white px-4 py-3" style="border-radius:0 0 16px 16px">
            {{ $produits->links() }}
        </div>
        @endif
    </div>
</div>
@endsection