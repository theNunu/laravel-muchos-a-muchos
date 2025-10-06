<?php

namespace App\Repositories;

use App\Models\Role;

class RoleRepository

{

    public function all()
    {
        return Role::select('id','name', 'description')->get();
    }

    public function allRolesWithOptions()
    {
        return Role::with('options')->get();
    }

    public function create(array $data)
    {
        return Role::create($data);
    }

    public function assingOptionsToRoles($rol_id, $opcion_id)
    {
        // $rol = Role::findOrFail($rol_id);
        // $rol->options()->attach($opcion_id);
        // return $rol->load('options');
        // $rol = Role::findOrFail($rol_id);
        // $rol->opciones()->syncWithoutDetaching((array) $opcion_id);
        // return $rol->load('options');

        $rol = Role::findOrFail($rol_id);

        // Esto guarda en la tabla pivote
        $rol->options()->syncWithoutDetaching([$opcion_id]);

        // ⚠️ Aquí es importante recargar la relación para que venga en la respuesta
        return $rol->load('options');
    }
}
