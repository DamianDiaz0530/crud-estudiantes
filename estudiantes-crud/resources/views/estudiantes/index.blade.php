@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">Lista de Estudiantes</h2>
    <a href="{{ route('estudiantes.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded">
        Nuevo Estudiante
    </a>
</div>

<div class="bg-white rounded shadow-sm overflow-hidden border border-gray-200">
    <table class="min-w-full text-left">
        <thead class="bg-gray-200 text-gray-700">
            <tr>
                <th class="py-3 px-4 border-b">Nombre</th>
                <th class="py-3 px-4 border-b">Correo</th>
                <th class="py-3 px-4 border-b">Carrera</th>
                <th class="py-3 px-4 border-b">Semestre</th>
                <th class="py-3 px-4 border-b text-center">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($estudiantes as $estudiante)
            <tr class="hover:bg-gray-50 border-b border-gray-100">
                <td class="py-3 px-4">{{ $estudiante->nombre }}</td>
                <td class="py-3 px-4">{{ $estudiante->correo }}</td>
                <td class="py-3 px-4">{{ $estudiante->carrera->nombre ?? 'N/A' }}</td>
                <td class="py-3 px-4">{{ $estudiante->semestre }}</td>
                <td class="py-3 px-4 text-center">
                    <a href="{{ route('estudiantes.edit', $estudiante->id) }}" class="text-blue-600 hover:underline mr-3">Editar</a>
                    <form action="{{ route('estudiantes.destroy', $estudiante->id) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar estudiante?');">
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