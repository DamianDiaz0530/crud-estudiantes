@extends('layouts.app')

@section('content')
<h2 class="text-2xl font-bold mb-6">Registrar Carrera</h2>

<div class="bg-white p-6 rounded shadow-sm border border-gray-200 max-w-lg">
    <form action="{{ route('carreras.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Nombre:</label>
            <input type="text" name="nombre" class="w-full border border-gray-300 p-2 rounded" required>
        </div>
        
        <div class="mt-6">
            <a href="{{ route('carreras.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white py-2 px-4 rounded mr-2">Cancelar</a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded">Guardar</button>
        </div>
    </form>
</div>
@endsection