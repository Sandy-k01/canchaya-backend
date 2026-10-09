<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cancha;
use Illuminate\Http\JsonResponse;

class CanchaController extends Controller
{
    // Lista de canchas (requiere sesión iniciada)
    public function index(): JsonResponse
    {
        return response()->json(Cancha::orderBy('id')->get());
    }
}
