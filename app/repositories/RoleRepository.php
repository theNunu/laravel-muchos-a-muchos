<?php

namespace App\Repositories;

use App\Models\Role;

class RoleRepository

{

    public function all()
    {
        return Role::select('id', 'name', 'description')->get();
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
