@extends('layouts.app')

@section('content')
<h2 class="text-2xl font-bold mb-6">Registrar Estudiante</h2>

<div class="bg-white p-6 rounded shadow-sm border border-gray-200 max-w-2xl">
    <form action="{{ route('estudiantes.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Nombre:</label>
            <input type="text" name="nombre" class="w-full border border-gray-300 p-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Correo:</label>
            <input type="email" name="correo" class="w-full border border-gray-300 p-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Carrera:</label>
            <select name="carrera_id" class="w-full border border-gray-300 p-2 rounded" required>
                <option value="">Selecciona...</option>
                @foreach($carreras as $carrera)
                    <option value="{{ $carrera->id }}">{{ $carrera->nombre }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 font-bold mb-2">Semestre:</label>
            <input type="number" name="semestre" class="w-full border border-gray-300 p-2 rounded" required>
        </div>
        
        <div class="mt-6">
            <a href="{{ route('estudiantes.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white py-2 px-4 rounded mr-2">Cancelar</a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded">Guardar</button>
        </div>
    </form>
</div>
@endsection