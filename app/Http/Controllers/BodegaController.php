<?php

namespace App\Http\Controllers;

use App\Models\Bodega;
use App\Models\Encargado;
use Illuminate\Http\Request;

class BodegaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $estado = $request->input('estado', 'todos');
        $bodegas = Bodega::with('encargados');

        if ($estado !== 'todos') {
            $bodegas->where('estado', $estado);
        }

        return view('bodegas.index', ['bodegas' => $bodegas->get()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $encargados = Encargado::all();
        return view('bodegas.create', compact('encargados'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $messages = [
            'codigo.unique' => 'El código de Bodega a crear YA EXISTE.',
        ];
        
        $data = $request->validate([
            'codigo' => 'required|string|max:5|unique:bodegas',
            'nombre' => 'required|string|max:100',
            'direccion' => 'required|string|max:150',
            'dotacion' => 'required|integer|min:1',
            'estado' => 'required|in:Activada,Desactivada',
            'encargados' => 'array'
        ], $messages);

        $bodega = Bodega::create($data);
        if(isset($data['encargados'])){
            $bodega->encargados()->sync($data['encargados']);
        }

        return redirect()->route('bodegas.index')->with('success', 'Bodega creada correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Bodega $bodega)
    {
        $encargados = Encargado::all();
        return view('bodegas.edit', compact('bodega', 'encargados'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Bodega $bodega)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:100',
            'direccion' => 'required|string|max:150',
            'dotacion' => 'required|integer|min:1',
            'estado' => 'required|in:Activada,Desactivada',
            'encargados' => 'array'
        ]);

        $bodega->update($data);
        $bodega->encargados()->sync($data['encargados'] ?? []);
        return redirect()->route('bodegas.index')->with('success', 'Bodega actualizada correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Bodega $bodega)
    {
        $bodega->delete();
        return redirect()->route('bodegas.index')->with('success', 'Bodega eliminada correctamente.');
    }
}
