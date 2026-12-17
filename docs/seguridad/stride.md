# Modelado de amenazas (STRIDE) - CanchaYa
Elaborado por lectura de código (rama feature/HU-11). Riesgo = probabilidad (1-3) x impacto (1-3). La valoración debe confirmarla el estudiante.

## DFD y límites de confianza
```mermaid
flowchart LR
  C[Cliente]
  A[Administrador]
  subgraph TB1[Limite: navegador]
    F[Frontend Quasar]
    LS[(localStorage)]
  end
  subgraph TB2[Limite: servidor]
    API[API Laravel]
  end
  subgraph TB3[Limite: datos]
    DB[(PostgreSQL)]
  end
  C --> F
  A --> F
  F <--> LS
  F -- JSON y token Bearer --> API
  API -- consultas --> DB
```

## Amenazas
| ID | STRIDE | Componente | Amenaza | P x I | Control | Estado |
|---|---|---|---|---|---|---|
| T01 | S | Login | Fuerza bruta de contraseñas | 2x3=6 | 5 intentos por minuto (routes/api.php:13) | Mitigado, sin prueba |
| T02 | S | Token en localStorage | Robo de token por XSS | 2x3=6 | Vue escapa la salida; no se halló v-html | Parcial: sin CSP ni expiración (config/sanctum.php:53) |
| T03 | T | Cancelar reserva | Dos cancelaciones simultáneas sobrescriben autor y motivo | 1x2=2 | Actualización condicional (app/Http/Controllers/Api/ReservaController.php:220) | Corregido; sin prueba de concurrencia |
| T04 | T | Reservar | Dos reservas del mismo horario | 2x2=4 | Bloqueo (app/Http/Controllers/Api/ReservaController.php:130) e índice único | Mitigado |
| T05 | T | Límite de 3 reservas | Peticiones simultáneas en canchas distintas podrían superarlo (se bloquea la cancha, no el usuario) | 1x2=2 | Ninguno específico | Abierto, detectado por lectura |
| T06 | R | Cancelaciones | Negar quién canceló | 1x2=2 | Se guarda autor, fecha y motivo (app/Http/Controllers/Api/ReservaController.php:198) | Mitigado |
| T07 | R | Inicio de sesión y cambios del admin | Sin registro de auditoría | 2x2=4 | Ninguno | Abierto |
| T08 | I | Reservas ajenas | Ver o cancelar datos de otro cliente | 2x3=6 | Filtro por usuario y 404 (app/Http/Controllers/Api/ReservaController.php:194) | Mitigado; BDD HU-11 |
| T09 | I | Errores | APP_DEBUG activo expone trazas | 2x2=4 | .env.example trae true (.env.example:4) | Abierto: usar false al desplegar |
| T10 | I | Repositorio | Contraseñas de práctica en el historial | 3x3=9 | Quitadas de los archivos actuales y cambiadas | **Abierto** |
| T11 | D | Registro y API | Abuso masivo de peticiones | 2x2=4 | Solo el login tiene límite | Abierto |
| T12 | E | Funciones de administrador | Un cliente usa rutas de admin | 2x3=6 | soloAdmin (app/Http/Controllers/Api/CanchaController.php:34); el registro fija rol cliente | Mitigado |
