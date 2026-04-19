<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Escolar</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen text-gray-800">
    
    <nav class="bg-gray-800 text-white p-4 shadow-md">
        <div class="container mx-auto flex justify-between items-center">
            <a href="{{ route('estudiantes.index') }}" class="text-xl font-bold uppercase tracking-wide">Control Escolar</a>
            <div class="flex gap-6 text-sm font-medium">
                <a href="{{ route('carreras.index') }}" class="hover:text-gray-300 transition">Carreras</a>
                <a href="{{ route('estudiantes.index') }}" class="hover:text-gray-300 transition">Estudiantes</a>
            </div>
        </div>
    </nav>

    <main class="container mx-auto mt-8 p-4">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>