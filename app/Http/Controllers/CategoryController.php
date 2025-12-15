<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Show all categories.
     */
    public function index(): View
    {
        // Obtener todas las categorías
        $categories = Category::all();

        return view('categories.index', compact('categories'));
    }

    /**
     * Show products from a specific category.
     */
    public function show(string $id): View
    {
        // Validar formato del ID
        if (!is_numeric($id) || $id < 1) {
            abort(404, 'ID de categoría inválido');
        }

        $category = Category::find($id);

        if (!$category) {
            abort(404, 'Categoría no encontrada');
        }

        // Obtener productos de la categoría con sus ofertas
        $categoryProducts = $category->products()->with('offer')->get();

        return view('categories.show', compact('category', 'categoryProducts'));
    }
}
