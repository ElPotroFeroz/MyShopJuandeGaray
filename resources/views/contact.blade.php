@extends('layouts.public')

@section('title', 'Contacto - Mi Tienda')

@section('content')
    <div class="container mx-auto px-6 py-8">
        <div class="max-w-2xl mx-auto">
            
            <!-- Encabezado -->
            <div class="mb-8 text-center">
                <h1 class="text-3xl font-bold text-gray-900 mb-4">Contacta con Nosotros</h1>
                <p class="text-gray-800">Estamos aquí para ayudarte. Envíanos un mensaje.</p>
            </div>

            <!-- Formulario de Contacto -->
            <div class="bg-black/90 rounded-lg shadow-lg p-8">
                <form method="POST" action="{{ route('contact.send') }}">
                    @csrf

                    <!-- Nombre -->
                    <div class="mb-6">
                        <label for="name" class="block text-sm font-medium text-blue-700 mb-2">
                            {{ __('Nombre') }}
                        </label>
                        <input type="text" id="name" name="name" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                               value="{{ old('name') }}" required>
                        @error('name')
                            <span class="text-red-600 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="mb-6">
                        <label for="email" class="block text-sm font-medium text-blue-700 mb-2">
                            {{ __('Email') }}
                        </label>
                        <input type="email" id="email" name="email" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                               value="{{ old('email') }}" required>
                        @error('email')
                            <span class="text-red-600 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Asunto -->
                    <div class="mb-6">
                        <label for="subject" class="block text-sm font-medium text-blue-700 mb-2">
                            {{ __('Asunto') }}
                        </label>
                        <input type="text" id="subject" name="subject" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                               value="{{ old('subject') }}" required>
                        @error('subject')
                            <span class="text-red-600 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Mensaje -->
                    <div class="mb-6">
                        <label for="message" class="block text-sm font-medium text-blue-700 mb-2">
                            {{ __('Mensaje') }}
                        </label>
                        <textarea id="message" name="message" rows="5"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                                  required>{{ old('message') }}</textarea>
                        @error('message')
                            <span class="text-red-600 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Botón Enviar -->
                    <div class="flex justify-end">
                        <button type="submit" 
                                class="px-6 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition font-medium">
                            {{ __('Enviar Mensaje') }}
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
@endsection
