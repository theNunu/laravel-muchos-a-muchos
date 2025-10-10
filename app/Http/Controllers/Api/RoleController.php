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

    public function show($id){
        $role = $this->roleService->getRoleById($id);

        return response()->json($role, 200);
        // return "el show desde controller, el id es {$id}";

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
       //Valida los datos del request contra las reglas que especifiques.
        $validated = $request->validate([
            'role_id' => 'required|exists:roles,id',
            // required =>la clave role_id debe existir en el request.
            // exists:roles,id =>su valor debe existir en la tabla roles en la columna id.

            // 'option_id' => 'required|exists:options,id'

            'options_ids' => 'required|array',
            //options_ids debe exitir ser un array
            'options_ids.*' => 'exists:options,id',
            /*Cada elemento del array options_ids (options_ids[0], options_ids[1], ...) 
            debe existir en la tabla options en la columna id.
            */
            
        ]);

        $result = $this->roleService->assignOptionToRole(
            $validated['role_id'],
            $validated['options_ids']
        );

        return response()->json([
            'message' => 'Opción asignada correctamente al rol',
            'data' => $result
        ], 201);
    }
}
