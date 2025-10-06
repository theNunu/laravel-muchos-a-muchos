<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\OptionService;
use Illuminate\Http\Request;

class OptionController extends Controller
{
    protected $optionService;

    public function __construct(OptionService $optionService)
    {
        $this->optionService = $optionService;
    }

    // public function anything(){
    //     return "waaaazaaa";
    // }

    public function index()
    {
        $options = $this->optionService->getAllOptions();

        return response()->json([
            'data' => $options
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string'
        ]);

        $opcion = $this->optionService->createOption($validated);

        $optionDatos =   " nombre: {$opcion['name']} - creado el : {$opcion['created_at']}";

        return response()->json([
            'message' => 'Opción creada correctamente',
            'data' => $optionDatos
        ], 201);
    }
}
