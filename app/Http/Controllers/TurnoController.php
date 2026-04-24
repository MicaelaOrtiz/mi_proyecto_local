<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paciente;
use Inertia\Inertia;

class PacienteController extends Controller
{
    // Listar pacientes
    public function index()
    {
        $pacientes = Paciente::all();

        return Inertia::render('Pacientes/Index', [
            'pacientes' => $pacientes
        ]);
    }

    // Formulario crear
    public function create()
    {
        return Inertia::render('Pacientes/Create');
    }

    // Guardar paciente
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'apellido' => 'required',
            'telefono' => 'required',
        ]);

        Paciente::create($request->all());

        return redirect()->route('pacientes.index');
    }

    // Mostrar detalle (opcional)
    public function show($id)
    {
        $paciente = Paciente::findOrFail($id);

        return Inertia::render('Pacientes/Show', [
            'paciente' => $paciente
        ]);
    }

    // Formulario editar
    public function edit($id)
    {
        $paciente = Paciente::findOrFail($id);

        return Inertia::render('Pacientes/Edit', [
            'paciente' => $paciente
        ]);
    }

    // Actualizar
    public function update(Request $request, $id)
    {
        $paciente = Paciente::findOrFail($id);

        $request->validate([
            'nombre' => 'required',
            'apellido' => 'required',
            'telefono' => 'required',
        ]);

        $paciente->update($request->all());

        return redirect()->route('pacientes.index');
    }

    // Eliminar
    public function destroy($id)
    {
        $paciente = Paciente::findOrFail($id);
        $paciente->delete();

        return redirect()->route('pacientes.index');
    }
}