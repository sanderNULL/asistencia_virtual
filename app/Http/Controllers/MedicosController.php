<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Http\Request;
use App\Models\Medicos;
class MedicosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $medicos = Medicos::all(); // Obtenemos todos los médicos
        return view('medicos.index', ['medicos' => $medicos]); // Pasamos a la vista
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('medicos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $medicos = new Medicos();
        $medicos->nombre = $request->nombre;
        $medicos->especialidad = $request->especialidad;
        $medicos->telefono = $request->telefono;
        $medicos->email = $request->email;
        $medicos->save();

        return Redirect::route('medicos.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $medicos = Medicos::findOrFail($id);
        return View('medicos.show', ['medicos' => $medicos]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $medicos = Medicos::findOrFail($id);
        return View('medicos.edit', ['medicos' => $medicos]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
