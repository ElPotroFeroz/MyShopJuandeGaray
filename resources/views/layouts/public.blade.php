<!DOCTYPE html>
<html lang="es">
<head>
    @include('partials.head')
</head>
<body class="bg-gray-600">
    <!-- Header usando partial -->
    @include('partials.header')
    <!-- Notificaciones Flash -->
    @include('partials.flash-messages')
    <!-- Contenido principal -->
    <main class="min-h-screen">
        @yield('content')
    </main>
    <!-- Footer usando partial -->
    @include('partials.footer')

    <!-- Widget de Chatbot -->
    <x-chatbot-widget />
    
    @stack('scripts')
</body>
</html>
