@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Modificar Carrera</h1>
    <p class="text-sm text-slate-500 mt-1">Actualiza la información de la carrera seleccionada.</p>
</div>

<div class="max-w-xl bg-white p-8 rounded-lg shadow-sm border border-slate-200">
    
    @if ($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-md text-sm">
            <ul class="list-disc pl-4 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('carreras.update', $carrera->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-6">
            <label for="nombre" class="block text-sm font-semibold text-slate-700 mb-2">Nombre de la Carrera</label>
            <input type="text" name="nombre" id="nombre" value="{{ $carrera->nombre }}" class="w-full border border-slate-300 text-slate-800 p-2.5 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-shadow" required>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('carreras.index') }}" class="px-4 py-2 bg-white border border-slate-300 text-slate-700 rounded-md hover:bg-slate-50 font-medium transition-colors">
                Cancelar
            </a>
            <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded-md hover:bg-slate-900 font-medium shadow-sm transition-colors">
                Actualizar Datos
            </button>
        </div>
    </form>
</div>
@endsection