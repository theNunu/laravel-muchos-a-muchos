<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\RoleService;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    protected $roleService;

    public function __construct(RoleService $roleService)
    {
        $this->roleService = $roleService;
    }

    public function index()
    {
        $roles = $this->roleService->getAllRoles();

        return response()->json([
            'data' => $roles
        ]);
    }

    public function indexRolesWithOptions()
    {
        $roles = $this->roleService->getRolesWithOptions();

        return response()->json([
            'data' => $roles
        ]);
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'description' => 'required|string'
        ]);

        $role = $this->roleService->createRole($validated);

        return response()->json([
            'message' => 'Rol creado correctamente',
            'data' => $role
        ], 201);
    }

    public function assignOption(Request $request)
    {

        // dd('asignar opciones a roles');
        $validated = $request->validate([
            'role_id' => 'required|exists:roles,id',
            'option_id' => 'required|exists:options,id'
        ]);

        $result = $this->roleService->assignOptionToRole(
            $validated['role_id'],
            $validated['option_id']
        );

        return response()->json([
            'message' => 'Opción asignada correctamente al rol',
            'data' => $result
        ], 201);
    }
}
