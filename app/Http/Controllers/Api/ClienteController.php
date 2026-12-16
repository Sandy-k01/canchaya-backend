<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Reglas;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    // El administrador busca clientes (por nombre o correo) para reservar a su nombre
    public function index(Request $request): JsonResponse
    {
        $this->soloAdmin($request);
        $data = $request->validate(['buscar' => ['nullable', 'string', 'max:100']]);

        $consulta = User::where('rol', 'cliente')->orderBy('name')->limit(20);

        if (! empty($data['buscar'])) {
            $patron = Reglas::patronBusqueda($data['buscar']);
            $consulta->where(function ($q) use ($patron) {
                $q->whereRaw('LOWER(name) LIKE ?', [$patron])->orWhereRaw('LOWER(email) LIKE ?', [$patron]);
            });
        }

        return response()->json($consulta->get(['id', 'name', 'email', 'telefono'])->values());
    }
}
