<div class="bg-black border border-gray-300 rounded-lg shadow-lg p-6 product-card cursor-pointer {{$class }}">
    <div class="text-primary-500 mb-4">
        @if (file_exists(public_path('images/logo-sincirculo-blanco.jpg')))
            <img src="{{ asset('images/logo-sincirculo-blanco.jpg') }}" alt="Logo" class="w-20 h-20 object-contain mx-auto" />
        @else
            <div class="text-4xl text-primary-500 mb-4">📦</div>
        @endif
    </div>
    <h4 class="text-xl font-bold mb-2 text-blue-900">{{ $category->name }}</h4>
    <p class="text-white mb-4">{{ $category->description }}</p>
    <a href="{{ route('categories.show', $category->id) }}"class="text-primary-600 font-semibold hover:text-primary-700 transition">
        Ver Productos →
    </a>
</div>
