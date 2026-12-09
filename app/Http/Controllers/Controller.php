<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

abstract class Controller
{
    /** RN-17: solo el administrador gestiona canchas y horarios y ve todas las reservas. */
    protected function soloAdmin(Request $request): void
    {
        abort_unless($request->user()?->esAdmin(), 403, 'Solo el administrador puede realizar esta acción.');
    }

    /** Rechaza la solicitud con un mensaje claro (HTTP 422). */
    protected function rechazar(string $campo, string $mensaje): never
    {
        throw ValidationException::withMessages([$campo => [$mensaje]]);
    }
}
