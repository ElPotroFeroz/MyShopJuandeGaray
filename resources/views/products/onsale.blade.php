@extends('layouts.public')

@section('title', 'Productos en Oferta')

@section('content')
<div class="container mx-auto px-6 py-8">

    <h1 class="text-3xl font-bold text-gray-900 mb-8">
        🔥 Productos en Oferta
    </h1>

    @if($products->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($products as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    @else
        <div class="text-center py-12">
            <p class="text-gray-500 text-lg">
                No hay productos en oferta actualmente.
            </p>
        </div>
    @endif

</div>
@endsection
