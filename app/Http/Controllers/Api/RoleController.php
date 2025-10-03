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

    public function assignOption(Request $request)
    {
        $validated = $request->validate([
            'rol_id' => 'required|exists:roles,id',
            'option_id' => 'required|exists:options,id'
        ]);

        $result = $this->roleService->assignOptionToRole(
            $validated['rol_id'],
            $validated['option_id']
        );

        return response()->json([
            'message' => 'Opción asignada correctamente al rol',
            'data' => $result
        ], 200);
    }
}
