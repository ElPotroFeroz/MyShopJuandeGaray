@extends('layouts.public')

@section('title', 'Bienvenido - Mi Tienda')

@push('styles')
    <style>
        .hero-gradient {
            /*background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); */
            background: black;
        }
        .element:hover {
            animation-name: movimientos;
            animation-duration: 4s;
            animation-direction: alternate;
            animation-iteration-count: infinite;
        }

        @keyframes movimientos {
            0% {
                transform: scale(1) rotate(1deg);
                opacity: 0;
            }
            50% {
                transform: scale(3) rotate(90deg);
                opacity: 100;
            }
            100% {
                transform: scale(0) rotate(180deg);
                opacity: 0;
            }
        }
    </style>
@endpush

@section('content')
    <!-- Hero Section -->
    <section class="hero-gradient text-white py-20">
        <div class="container mx-auto px-6 text-center">
            <div class="flex flex-col md:flex-row items-center gap-8">
                <!-- Logo a la izquierda -->
                <div class="element flex-shrink-0 md:ml-8 lg:ml-12">
                    <img src="{{ asset('images/logo-sincirculo-blanco.jpg') }}" alt="Logo" class="h-24 w-24 md:h-32 md:w-32 object-contain">
                </div>
                
                <!-- Contenido a la derecha -->
                <div class="flex-1 text-center md:text-left md:ml-24 lg:ml-40">
                    <h2 class="text-4xl md:text-6xl font-extrabold leading-tight mb-6">
                        Bienvenido a Digital AiStep
                    </h2>

                    <p class="text-xl md:text-2xl text-blue-100 mb-8 max-w-3xl mx-auto md:mx-0">
                        Descubre una amplia variedad de productos para mejorar tu negocio.
                        Impulsate con transformación digital y aprovechate de la oportunidad de la IA.
                    </p>

                    <div class="flex flex-wrap justify-center md:justify-start gap-4">
                        <a href="{{ route('products.index') }}"
                           class="bg-white text-primary-600 font-bold py-4 px-8 roundedfull
                                  hover:bg-gray-100 transition duration-300 ease-in-out transform hover:scale105">
                            Ver Productos
                        </a>

                        <a href="{{ route('products.on-sale') }}"
                           class="border-2 border-white text-white font-bold py-4 px-8 rounded-full
                                  hover:bg-white hover:text-primary-600 transition duration-300 easein-out">
                            🏷 Ofertas Especiales
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categorías Destacadas -->
    <section class="py-16">
        <div class="container mx-auto px-6">
            <h3 class="text-3xl font-bold mb-12 text-center text-gray-900">
                Nuestras Categorías
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @forelse($featuredCategories as $category)
                    <x-category-card :category="$category" />
                @empty
                    <div class="col-span-full text-center py-12">
                        <p class="text-gray-500 text-lg">No hay categorías disponibles.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Productos Destacados -->
    <section class="py-16 bg-gray-100">
        <div class="container mx-auto px-6">
            <h3 class="text-3xl font-bold mb-12 text-center text-gray-900">
                Productos Destacados
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($featuredProducts as $product)
                    <x-product-card :product="$product" />
                @empty
                    <div class="col-span-full text-center py-12">
                        <p class="text-gray-500 text-lg">No hay productos destacados.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
