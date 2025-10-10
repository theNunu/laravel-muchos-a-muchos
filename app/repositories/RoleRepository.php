<?php

namespace App\Repositories;

use App\Models\Role;

class RoleRepository

{

    public function all()
    {
        return Role::select('id', 'name', 'description')->get();
    }

    public function findById($id)
    {

        // return Role::with('options')->findOrFail($id);
        // Busca el rol por su ID y carga sus opciones
        $roleWithOptions = Role::with('options')->findOrFail($id);

        /* Usa with('options') para cargar también todas las opciones relacionadas.
        Si no lo encuentra, lanza automáticamente un error 404 (gracias a findOrFail). */
        return [
            'id de rol' => $roleWithOptions->id, // si colocas un campo que no es saldra null
            'name de rol' => $roleWithOptions->name, // o 'nombre' si tu columna se llama así
            'options' => $roleWithOptions->options->map(function ($option) {
                /* $role->options->map()
                map() recorre cada opción relacionada.
                 En cada iteración, tú decides qué campos conservar.
                Aquí nos quedamos solo con id y name.*/
                return [
                    'id de opcion' => $option->id,
                    'name de opcion' => $option->name, // o 'nombre' si tu columna se llama así
                ];
            })->values(), // values() elimina los índices numéricos del array (no enntiendo el uso de values)
        ];

        /*

        lo que vota

        {
    "id de rol": 3,
    "name de rol": "lider del proyecto",
    "options": [
        {
            "id de opcion": 3,
            "name de opcion": "la opcion tres"
        },
        {
            "id de opcion": 4,
            "name de opcion": "la opcion cuatro"
        },
        {
            "id de opcion": 10,
            "name de opcion": "la opcion diez"
        }
    ]
}


         */
    }

    public function allRolesWithOptions()
    {
        return Role::with('options')->get();
    }

    public function create(array $data)
    {
        return Role::create($data);
    }

    // public function assingOptionsToRoles($rol_id, $opcion_id)
    // {
    //     $rol = Role::findOrFail($rol_id);

    //     // Esto guarda en la tabla pivote
    //     $rol->options()->sync([$opcion_id]);
    //puede funcionar tambien sin las [] asi:  $rol->options()->sync($opcion_id);

    //     // ⚠️ Aquí es importante recargar la relación para que venga en la respuesta
    //     return $rol->load('options');
    // }

    public function assingOptionsToRoles($rol_id, array $options_id)
    {
        $rol = Role::findOrFail($rol_id);

        // Esto guarda en la tabla pivote
        $rol->options()->sync($options_id);

        // ⚠️ Aquí es importante recargar la relación para que venga en la respuesta
        return $rol->load('options');
    }
}
