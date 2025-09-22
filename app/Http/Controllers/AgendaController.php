<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Businnes;
use App\Models\User;
use Illuminate\Http\Request;


class AgendaController extends Controller

{
    public function index()
    {
        $Agenda = Agenda::included()
                    ->filter()
                    ->sort()
                    ->getOrPaginate();
        return response()->json($Agenda);   
    }

    public function store(Request $request)
    {
        $request->validate([
         'categoria' => 'required|string',
        ]);

        $Agenda = Agenda::create($request->all());
        
        // Cargar las relaciones después de crear
        $Agenda->load(['Businnes','User']);
        
        return response()->json($Agenda, 201);
    }

    /**
     * Mostrar una relación específica con sus datos relacionados
     */
    public function show($id)
    {
        $Agenda = Agenda::with('Publications')->findOrFail($id);
        return response()->json($Agenda);
    }

    /**
     * Actualizar una relación existente
     */
    public function update(Request $request, Agenda $Agenda)
    {
        $request->validate([
            'categoria' => 'required|string',    
        ]);

        $Agenda->update($request->all());
        
        $Agenda->load('Publications');
        
        return response()->json($Agenda);
    }

    /**
     * Eliminar una relación
     */
    public function destroy(Agenda $Agenda)
    {
        $Category->delete();
        return response()->json(['message' => 'Relación eliminada exitosamente'], 200);
    }

}