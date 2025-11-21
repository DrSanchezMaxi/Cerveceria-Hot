<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query()->where('active', true);

        // Filtro por estilo
        if ($request->filled('style')) {
            $query->where('style', $request->style);
        }

        // Búsqueda por nombre o estilo
        if ($request->filled('q')) {
            $q = '%'.$request->q.'%';
            $query->where(function ($qq) use ($q) {
                $qq->where('name', 'like', $q)
                ->orWhere('style', 'like', $q);
            });
        }


        // Paginación
        $products = $query->orderBy('name')->paginate(8)->withQueryString();

        // estilos únicos para el filtro
        $styles = Product::select('style')
            ->whereNotNull('style')
            ->distinct()
            ->pluck('style');

        return view('catalog.index', compact('products', 'styles'));
    }
}
