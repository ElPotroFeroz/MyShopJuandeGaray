<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Offer;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        // Mostrar todos los productos
        $products = Product::with(['category', 'offer'])->get();

        return view('products.index', compact('products'));
    }

    /**
     * Display only products that have an active offer.
     */
    public function onSale(): View
    {
        // Filtrar productos que tienen oferta activa
        $products = Product::with(['category', 'offer'])
            ->whereHas('offer', fn ($query) => $query->where('discount_percentage', '>', 0))
            ->get();

        return view('products.onsale', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        // Placeholder: en una app real se mostraría un formulario
        $categories = Category::all();
        $offers = Offer::all();

        return view('products.create', compact('categories', 'offers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Placeholder: en una app real se guardaría en la base de datos
        // Por ahora, redirigimos a la lista de productos
        return redirect()->route('products.index')
            ->with('success', 'Producto creado exitosamente (simulado)');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {
        // Validar formato del ID
        if (!is_numeric($id) || $id < 1) {
            abort(404, 'ID de producto inválido');
        }

        $product = Product::with(['category', 'offer'])->find($id);

        if (!$product) {
            abort(404, 'Producto no encontrado');
        }

        $category = $product->category;

        return view('products.show', compact('product', 'category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Placeholder: en una app real se mostraría un formulario de edición
        return redirect()->route('products.show', $id)
            ->with('success', 'Producto editado (simulado)');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Placeholder: en una app real se actualizaría en la base de datos
        return redirect()->route('products.show', $id)
            ->with('success', 'Producto actualizado exitosamente (simulado)');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Placeholder: en una app real se eliminaría de la base de datos
        return redirect()->route('products.index')
            ->with('success', 'Producto eliminado exitosamente (simulado)');
    }
}
