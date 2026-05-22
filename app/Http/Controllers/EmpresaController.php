<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmpresaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $empresas = Empresa::latest()->get();

        return inertia('Empresas/Index', [
            'empresas' => $empresas,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Empresa $empresa)
    {
        return inertia('Empresas/Form', [
            'empresa' => $empresa,
            'btn_accion' => 'Registrar'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'max:255'],
            'slug' => ['required', 'max:255', 'unique:empresas,slug'],
            'rut' => ['required', 'max:20'],
            'correo' => ['nullable', 'email'],
            'telefono' => ['nullable'],
            'direccion' => ['nullable']
        ]);

        Empresa::create($validated);

        return redirect()
            ->route('empresas.index')
            ->with('success', 'Empresa Creada correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Empresa $empresa)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Empresa $empresa)
    {
        return inertia('Empresas/Form',[
            'empresa' => $empresa,
            'btn_accion' => 'Actualizar'
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Empresa $empresa)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'max:255'],
            'slug' => [
                'required',
                'max:255',
                Rule::unique('empresas', 'slug')
                    ->ignore($empresa->id),
            ],
            'rut' => ['nullable', 'max:20'],
            'correo' => ['nullable', 'email'],
            'telefono' => ['nullable'],
        ]);

        $empresa->update($validated);

        return redirect()
            ->route('empresas.index')
            ->with('success', 'Empresa actualizada correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Empresa $empresa)
    {
        $empresa->delete();

        return redirect()
            ->route('empresas.index')
            ->with('success', 'Empresa eliminada correctamente');
    }
}
