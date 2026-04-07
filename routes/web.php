<?php

use App\Http\Controllers\ProduitController;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('produits.index');
});

Route::get('/boutique', function (Request $request) {
    $categories = Produit::distinct()->whereNotNull('categorie')->pluck('categorie');
    $query = Produit::query();
    if ($request->categorie) {
        $query->where('categorie', $request->categorie);
    }
    $produits = $query->paginate(8);
    return view('boutique', compact('produits', 'categories'));
})->middleware('auth')->name('boutique');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', fn() => redirect()->route('produits.index'))->name('dashboard');
    Route::get('/profile', fn() => redirect()->route('produits.index'))->name('profile.edit');
    Route::resource('produits', ProduitController::class);
});

require __DIR__.'/auth.php';