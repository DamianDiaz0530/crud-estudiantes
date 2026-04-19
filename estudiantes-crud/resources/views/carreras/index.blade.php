@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">Lista de Carreras</h2>
    <a href="{{ route('carreras.create') }}" class="bg-purple-600 hover:bg-blue-700 text-white py-2 px-4 rounded">
         + Nueva Carrera
    </a>
</div>

<div class="bg-white rounded shadow-sm overflow-hidden border border-gray-200">
    <table class="min-w-full text-left">
        <thead class="bg-gray-200 text-gray-700">
            <tr>
                <th class="py-3 px-4 border-b">ID</th>
                <th class="py-3 px-4 border-b">Nombre de Carrera</th>
                <th class="py-3 px-4 border-b text-center">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($carreras as $carrera)
            <tr class="hover:bg-gray-50 border-b border-gray-100">
                <td class="py-3 px-4">{{ $carrera->id }}</td>
                <td class="py-3 px-4">{{ $carrera->nombre }}</td>
                <td class="py-3 px-4 text-center">
                    <a href="{{ route('carreras.edit', $carrera->id) }}" class="text-blue-600 hover:underline mr-3">Editar</a>
                    <form action="{{ route('carreras.destroy', $carrera->id) }}" method="POST" class="inline" onsubmit="return confirm('¿Seguro que quieres eliminarla?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection