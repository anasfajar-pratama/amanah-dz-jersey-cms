<?php

namespace App\Http\Controllers;

use App\Services\PriceCalculatorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CalculatorController extends Controller
{
    public function __construct(private PriceCalculatorService $calculator) {}

    public function calculate(Request $request): JsonResponse
    {
        $request->validate([
            'service_id'  => 'required|integer|exists:services,id',
            'material_id' => 'required|integer|exists:materials,id',
            'quantity'    => 'required|integer|min:1|max:10000',
        ]);

        $result = $this->calculator->calculate(
            $request->service_id,
            $request->material_id,
            $request->quantity
        );

        return response()->json($result);
    }
}
