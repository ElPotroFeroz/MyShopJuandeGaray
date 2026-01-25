<!-- Carrito de Compras -->
<header class="bg-black shadow-lg relative" x-data="{ open: false }">
    <div class="container mx-auto px-6 py-4">
        <div class="flex items-center justify-between">
            <!-- Logo y Botón Hamburger (móvil) -->
            <div class="flex items-center space-x-4">
                <!-- Botón Hamburger para móvil -->
                <button @click="open = !open" class="md:hidden text-white hover:text-primary-600 focus:outline-none">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
                <a href="{{ route('welcome') }}" class="flex items-center space-x-2">
                    <img src="{{ asset('images/logo-sincirculo-blanco.jpg') }}" alt="Mi Tienda" class="h-10 w-auto">
                    <span class="text-2xl font-bold text-primary-600">Mi Tienda</span>
                </a>
            </div>
            
            <!-- Navegación Desktop -->
            @include('partials.navigation')
            
            <!-- Carrito -->
            @php
                $cart = session('cart', []);
                $totalQuantity = array_sum(array_column($cart, 'quantity'));
            @endphp
            <div class="flex items-center space-x-4">
                <a href="{{ route('cart.index') }}" 
                    class="text-white hover:text-primary-600 transition">
                    🛒 Carrito ( {{ $totalQuantity }} )
                </a>
            </div>
        </div>
        
        <!-- Menú Móvil -->
        <div x-show="open" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 transform -translate-y-1"
             x-transition:enter-end="opacity-100 transform translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 transform translate-y-0"
             x-transition:leave-end="opacity-0 transform -translate-y-1"
             class="md:hidden mt-4 pb-4 border-t border-gray-700">
            <nav class="flex flex-col space-y-2 pt-4">
                <a href="{{ route('welcome') }}"
                    class="text-white hover:text-primary-600 transition px-4 py-2 {{ request()->routeIs('welcome') ? 'text-primary-600 font-semibold' : '' }}">
                    Inicio
                </a>
                <a href="{{ route('products.index') }}"
                    class="text-white hover:text-primary-600 transition px-4 py-2 {{ request()->routeIs('products.*') ? 'text-primary-600 font-semibold' : '' }}">
                    Productos
                </a>
                <a href="{{ route('categories.index') }}"
                    class="text-white hover:text-primary-600 transition px-4 py-2 {{ request()->routeIs('categories.*') ? 'text-primary-600 font-semibold' : '' }}">
                    Categorías
                </a>
                <a href="{{ route('offers.index') }}"
                    class="text-white hover:text-primary-600 transition px-4 py-2 {{ request()->routeIs('offers.*') ? 'text-primary-600 font-semibold' : '' }}">
                    Ofertas
                </a>
                <a href="{{ route('contact') }}"
                    class="text-white hover:text-primary-600 transition px-4 py-2 {{ request()->routeIs('contact') ? 'text-primary-600 font-semibold' : '' }}">
                    Contacto
                </a>
                @auth
                    <a href="{{ route('dashboard') }}" 
                        class="text-white hover:text-primary-600 transition px-4 py-2 {{ request()->routeIs('dashboard') ? 'text-primary-600 font-semibold' : '' }}">
                        Dashboard
                    </a>
                @endauth
                @guest
                    <a href="{{ route('login') }}" 
                        class="text-white hover:text-primary-600 transition px-4 py-2 {{ request()->routeIs('login') ? 'text-primary-600 font-semibold' : '' }}">
                        Login
                    </a>
                @endguest
            </nav>
        </div>
    </div>
</header>