<?php

namespace App\Http\Controllers;

use App\Models\Contacto;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ContactoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Contacto::with('entidad')->get());
    }

   

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validated = $request->validate([

            'nombre' => 'required|string|max:191|unique:contactos,nombre',

            'email' => 'required|email|unique:contactos,email',

            'identificacion' => 'required|string|unique:contactos,identificacion',

            'entidad_id' => 'required|exists:entidades,id',

            'telefono' => 'nullable|string',
            'direccion' => 'nullable|string',
            'notas' => 'nullable|string',
            'fecha_nacimiento' => 'nullable|date',
        ],
        [
            'nombre.required' => 'El nombre es obligatorio',
            'nombre.unique' => 'Este nombre ya está registrado',

            'email.required' => 'El correo es obligatorio',
            'email.email' => 'El correo no es válido',
            'email.unique' => 'Este correo ya está registrado',

            'identificacion.required' => 'La identificación es obligatoria',
            'identificacion.unique' => 'Esta identificación ya existe',

            'entidad_id.required' => 'Debe seleccionar una entidad',
            'entidad_id.exists' => 'La entidad seleccionada no existe',
        ]
        );
        

        $contacto = Contacto::create($validated);

        return response()->json($contacto, Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return response()->json(Contacto::with('entidad')->findOrFail($id));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {

        $contacto = Contacto::findOrFail($id);

        $validated = $request->validate([

            'nombre' => 'sometimes|required|string|max:191|unique:contactos,nombre,' . $id,

            'email' => 'sometimes|required|email|unique:contactos,email,' . $id,

            'identificacion' => 'sometimes|required|string|unique:contactos,identificacion,' . $id,

            'entidad_id' => 'sometimes|required|exists:entidades,id',

            'telefono' => 'nullable|string',
            'direccion' => 'nullable|string',
            'notas' => 'nullable|string',
            'fecha_nacimiento' => 'nullable|date',
        ],
        [
            'nombre.required' => 'El nombre es obligatorio',
            'nombre.unique' => 'Este nombre ya está registrado',

            'email.required' => 'El correo es obligatorio',
            'email.email' => 'El correo no es válido',
            'email.unique' => 'Este correo ya está registrado',

            'identificacion.required' => 'La identificación es obligatoria',
            'identificacion.unique' => 'Esta identificación ya existe',

            'entidad_id.required' => 'Debe seleccionar una entidad',
            'entidad_id.exists' => 'La entidad seleccionada no existe',
        ]
        );

        $contacto->update($validated);

        return response()->json($contacto);
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Contacto::findOrFail($id)->delete();

        return response()->json(['message' => 'Contacto eliminado']);
    }
}
