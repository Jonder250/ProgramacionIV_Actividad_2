<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Estudiante;

class EstudianteController extends Controller
{
    public function index()
    {
        return Estudiante::all();
        return view('estudiantes.index', compact('estudiantes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('estudiantes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            "apellido" => 'required|string|max:255',
            'email' => 'required|email|unique:estudiantes,email',
            "codigo_estudiante" => 'required|string|unique:estudiantes,codigo_estudiante',
        ]);

        estudiante::create($request->all());

        return redirect()->route('estudiantes.index') -> with ('success', 'Estudiante creado exitosamente.');
        
    }

    /**
     * Display the specified resource.
     */
    public function show(Estudiante $estudiante)
    {
        return view('estudiantes.show', compact('estudiante'));
    }

    /**
     * Show the form for editing the specified resource.
     */
     public function edit (Estudiante $estudiante)
    
    {
        return view('estudiantes.edit', compact('estudiante'));
    }



    public function update(Request $request, Estudiante $estudiante)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            "apellido" => 'required|string|max:255',
            'email' => 'required|email|unique:estudiantes,email,' . $estudiante->id,
            "codigo_estudiante" => 'required|string|unique:estudiantes,codigo_estudiante,' . $estudiante->id,
        ]);

        $estudiante->update($request->all());

        return redirect()->route('estudiantes.index') -> with ('success', 'Estudiante actualizado exitosamente.');
    }
    


    public function destroy(Estudiante $estudiante)
    {
        $estudiante->delete();

        return redirect()->route('estudiantes.index') -> with ('success', 'Estudiante eliminado exitosamente.');
    }
}
