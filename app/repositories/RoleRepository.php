<?php 

namespace App\Repositories;

use App\Models\Role;

class RoleRepository
{
    public function assingOptionsToRoles($rol_id, $opcion_id)
    {
        $rol = Role::findOrFail($rol_id);
        $rol->options()->sync($opcion_id);
        return $rol->load('options');
    }
}