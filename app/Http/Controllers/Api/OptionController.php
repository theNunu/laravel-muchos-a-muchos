<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\OptionService;
use Illuminate\Http\Request;

class OptionController extends Controller
{
    protected $optionService;

    public function __construct(OptionService $opcionService)
    {
        $this->optionService = $opcionService;
    }

    public function anything(){
        return "waaaazaaa";
    }

    public function index()
    {

        dd('controller de options');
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

        return response()->json([
            'message' => 'Opción creada correctamente',
            'data' => $opcion
        ], 201);
    }
}
