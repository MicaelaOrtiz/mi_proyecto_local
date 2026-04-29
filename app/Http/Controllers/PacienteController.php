<?php

namespace App\Http\Controllers;

use App\Models\Paciente;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PacienteController extends Controller
{
    public function index()
    {
        $pacientes = Paciente::all();

        return Inertia::render('Pacientes/Index', [
            'pacientes' => $pacientes
        ]);
    }

    public function create()
    {
        return Inertia::render('Pacientes/Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'apellido' => 'required',
            'telefono' => 'required'
        ]);

        Paciente::create($request->all());

        return redirect()->route('pacientes.index');
    }

    public function edit(Paciente $paciente)
    {
        return Inertia::render('Pacientes/Edit', [
            'paciente' => $paciente
        ]);
    }

    public function update(Request $request, Paciente $paciente)
    {
        $request->validate([
            'nombre' => 'required',
            'apellido' => 'required',
            'telefono' => 'required'
        ]);

        $paciente->update($request->all());

        return redirect()->route('pacientes.index');
    }

    public function destroy(Paciente $paciente)
    {
        $paciente->delete();

        return redirect()->route('pacientes.index');
    }
}