@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Modificar Estudiante</h1>
    <p class="text-sm text-slate-500 mt-1">Actualiza la información del expediente académico del alumno.</p>
</div>

<div class="max-w-2xl bg-white p-8 rounded-lg shadow-sm border border-slate-200">
    
    @if ($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-md text-sm">
            <ul class="list-disc pl-4 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('estudiantes.update', $estudiante->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div class="md:col-span-2">
                <label for="nombre" class="block text-sm font-semibold text-slate-700 mb-2">Nombre Completo</label>
                <input type="text" name="nombre" id="nombre" value="{{ $estudiante->nombre }}" class="w-full border border-slate-300 text-slate-800 p-2.5 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-shadow" required>
            </div>

            <div class="md:col-span-2">
                <label for="correo" class="block text-sm font-semibold text-slate-700 mb-2">Correo Electrónico</label>
                <input type="email" name="correo" id="correo" value="{{ $estudiante->correo }}" class="w-full border border-slate-300 text-slate-800 p-2.5 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-shadow" required>
            </div>

            <div>
                <label for="carrera_id" class="block text-sm font-semibold text-slate-700 mb-2">Carrera Asignada</label>
                <select name="carrera_id" id="carrera_id" class="w-full border border-slate-300 text-slate-800 p-2.5 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-shadow bg-white" required>
                    @foreach($carreras as $carrera)
                        <option value="{{ $carrera->id }}" {{ $estudiante->carrera_id == $carrera->id ? 'selected' : '' }}>
                            {{ $carrera->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="semestre" class="block text-sm font-semibold text-slate-700 mb-2">Semestre Actual</label>
                <input type="number" name="semestre" id="semestre" value="{{ $estudiante->semestre }}" min="1" max="12" class="w-full border border-slate-300 text-slate-800 p-2.5 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-shadow" required>
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('estudiantes.index') }}" class="px-4 py-2 bg-white border border-slate-300 text-slate-700 rounded-md hover:bg-slate-50 font-medium transition-colors">
                Cancelar
            </a>
            <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded-md hover:bg-slate-900 font-medium shadow-sm transition-colors">
                Actualizar Datos
            </button>
        </div>
    </form>
</div>
@endsection