<?php

namespace App\Http\Controllers;

use App\Models\Estudiantes;
use App\Models\Carrera;
use Illuminate\Http\Request;

class EstudianteController extends Controller
{
    
    public function index()
    {
        $estudiantes = Estudiantes::with('carrera')->get();
        return view('estudiantes.index', compact('estudiantes'));
    }

    
    public function create()
    {
        $carreras = Carrera::all(); 
        return view('estudiantes.create', compact('carreras'));
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'correo' => 'required|email|unique:estudiantes',
            'carrera_id' => 'required|exists:carreras,id',
            'semestre' => 'required|integer|min:1|max:12',
        ]);

        Estudiantes::create($request->all());
        return redirect()->route('estudiantes.index')->with('success', 'Estudiantes registrado con éxito.');
    }

    
    public function edit(Estudiantes $estudiante)
    {
        $carreras = Carrera::all();
        return view('estudiantes.edit', compact('estudiante', 'carreras'));
    }

    
    public function update(Request $request, Estudiantes $estudiante)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'correo' => 'required|email|unique:estudiantes,correo,' . $estudiante->id,
            'carrera_id' => 'required|exists:carreras,id',
            'semestre' => 'required|integer|min:1|max:12',
        ]);

        $estudiante->update($request->all());
        return redirect()->route('estudiantes.index')->with('success', 'Estudiante actualizado.');
    }

    
    public function destroy($id)
    {
       
        $estudiante = Estudiante::findOrFail($id);
        
       
        $estudiante->delete();
        
        
        return redirect()->route('estudiantes.index');
    }
}