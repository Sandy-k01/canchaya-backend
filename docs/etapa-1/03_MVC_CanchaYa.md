# 03 — Diseño MVC de CanchaYa

Patrón **Modelo – Vista – Controlador** sobre Laravel 12 + PostgreSQL, derivado de las historias de usuario.

## 1. Flujo MVC

```mermaid
flowchart LR
  U[Navegador] -->|petición| R[routes/web.php]
  R --> C[Controlador]
  C -->|consulta/guarda| M[Modelo Eloquent]
  M --> DB[(PostgreSQL)]
  C -->|datos| V[Vista Blade / Plantilla Quasar]
  V -->|respuesta| U
```

## 2. Modelo de datos

```mermaid
erDiagram
  USERS ||--o{ RESERVAS : realiza
  CANCHAS ||--o{ RESERVAS : recibe
  USERS { bigint id PK
          string name
          string email UK
          string telefono
          string rol "admin|cliente"
          string password }
  CANCHAS { bigint id PK
            string nombre UK
            string deporte
            decimal precio_hora
            string estado "activa|inactiva" }
  RESERVAS { bigint id PK
             bigint user_id FK
             bigint cancha_id FK
             date fecha
             time hora_inicio
             time hora_fin
             decimal monto
             string estado "confirmada|cancelada" }
```

## 3. Trazabilidad HU → MVC

| HU | Ruta | Controlador@método | Modelo | Vista |
|---|---|---|---|---|
| HU-001 | `GET/POST /register` | RegisterController | User | auth/register |
| HU-002 | `GET/POST /login`, `POST /logout` | LoginController | User | auth/login |
| HU-003 | `GET /canchas/create`, `POST /canchas` | CanchaController@create/store | Cancha | canchas/create |
| HU-004 | `GET /canchas/{id}/edit`, `PUT /canchas/{id}` | CanchaController@edit/update | Cancha, Reserva | canchas/edit, canchas/index |
| HU-005 | `GET /disponibilidad?fecha=` | DisponibilidadController@index | Cancha, Reserva | disponibilidad/index |
| HU-006 | `POST /reservas` | ReservaController@store | Reserva, Cancha | disponibilidad/index, reservas/index |
| HU-007 | `GET /mis-reservas` | ReservaController@index | Reserva | reservas/index |
| HU-008 | `PATCH /reservas/{id}/cancelar` | ReservaController@cancelar | Reserva | reservas/index |
| HU-009 | `GET /admin/reservas?fecha=&cancha_id=` | Admin\ReservaController@index | Reserva | admin/reservas/index |

## 4. Migraciones (`database/migrations/`)

Crear con `php artisan make:migration ...` y reemplazar el contenido.

**`xxxx_add_rol_telefono_to_users_table.php`**
```php
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->string('telefono', 20)->nullable()->after('email');
            $table->string('rol', 20)->default('cliente')->after('telefono'); // admin | cliente
        });
    }
    public function down(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['telefono', 'rol']);
        });
    }
};
```

**`xxxx_create_canchas_table.php`**
```php
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('canchas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre')->unique();
            $table->string('deporte', 50);
            $table->decimal('precio_hora', 8, 2);
            $table->string('estado', 20)->default('activa'); // activa | inactiva
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('canchas'); }
};
```

**`xxxx_create_reservas_table.php`**
```php
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('reservas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('cancha_id')->constrained('canchas');
            $table->date('fecha');
            $table->time('hora_inicio');
            $table->time('hora_fin');
            $table->decimal('monto', 8, 2);
            $table->string('estado', 20)->default('confirmada'); // confirmada | cancelada
            $table->timestamps();
            $table->index(['cancha_id', 'fecha']);
        });

        // Defensa extra (PostgreSQL): no duplicar el mismo inicio en una cancha/fecha confirmada
        DB::statement("CREATE UNIQUE INDEX reservas_slot_unico
            ON reservas (cancha_id, fecha, hora_inicio) WHERE estado = 'confirmada'");
    }
    public function down(): void { Schema::dropIfExists('reservas'); }
};
```

## 5. Modelos (`app/Models/`)

```php
// Cancha.php
class Cancha extends Model
{
    protected $fillable = ['nombre', 'deporte', 'precio_hora', 'estado'];
    public function reservas() { return $this->hasMany(Reserva::class); }
    public function scopeActivas($q) { return $q->where('estado', 'activa'); }
}

// Reserva.php
class Reserva extends Model
{
    protected $fillable = ['user_id','cancha_id','fecha','hora_inicio','hora_fin','monto','estado'];
    protected $casts = ['fecha' => 'date'];
    public function user()   { return $this->belongsTo(User::class); }
    public function cancha() { return $this->belongsTo(Cancha::class); }
    public function scopeConfirmadas($q) { return $q->where('estado', 'confirmada'); }
}

// User.php (agregar)
protected $fillable = ['name','email','telefono','rol','password'];
public function reservas() { return $this->hasMany(Reserva::class); }
public function esAdmin(): bool { return $this->rol === 'admin'; }
```

## 6. Controlador principal — `ReservaController@store` (HU-006)

```php
use App\Models\{Cancha, Reserva};
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

public function store(Request $request)
{
    $data = $request->validate([
        'cancha_id'      => ['required', 'exists:canchas,id'],
        'fecha'          => ['required', 'date', 'after_or_equal:today'],
        'hora_inicio'    => ['required', 'date_format:H:i'],
        'duracion_horas' => ['required', 'in:1,2'],                 // BR-004
    ]);

    $inicio = Carbon::parse("{$data['fecha']} {$data['hora_inicio']}");
    $fin    = $inicio->copy()->addHours((int) $data['duracion_horas']);

    DB::transaction(function () use ($data, $inicio, $fin, $request) {
        $cancha = Cancha::lockForUpdate()->findOrFail($data['cancha_id']); // evita doble reserva

        $fallo = fn(string $m) => throw ValidationException::withMessages(['reserva' => $m]);

        if ($cancha->estado !== 'activa')                      $fallo('La cancha no está disponible.');          // BR-006
        if ($inicio->minute !== 0 || $inicio->hour < 8)         $fallo('Horario fuera de atención.');             // BR-003
        if ($fin->toDateString() !== $inicio->toDateString() || $fin->hour > 22 || ($fin->hour === 22 && $fin->minute > 0))
                                                                $fallo('La reserva debe terminar a las 22:00 como máximo.');
        if ($inicio->isPast())                                  $fallo('No se puede reservar en el pasado.');     // BR-007

        $futuras = Reserva::confirmadas()->where('user_id', $request->user()->id)
            ->where(fn($q) => $q->where('fecha', '>', today())
                ->orWhere(fn($q2) => $q2->where('fecha', today())->where('hora_inicio', '>', now()->format('H:i:s'))))
            ->count();
        if ($futuras >= 3)                                      $fallo('Alcanzaste el máximo de 3 reservas futuras.'); // BR-008

        $solapa = Reserva::confirmadas()->where('cancha_id', $cancha->id)->where('fecha', $data['fecha'])
            ->where('hora_inicio', '<', $fin->format('H:i:s'))
            ->where('hora_fin',    '>', $inicio->format('H:i:s'))->exists();
        if ($solapa)                                            $fallo('Horario no disponible.');                 // BR-005

        Reserva::create([
            'user_id'     => $request->user()->id,
            'cancha_id'   => $cancha->id,
            'fecha'       => $data['fecha'],
            'hora_inicio' => $inicio->format('H:i:s'),
            'hora_fin'    => $fin->format('H:i:s'),
            'monto'       => $cancha->precio_hora * (int) $data['duracion_horas'],   // BR-010
            'estado'      => 'confirmada',
        ]);
    });

    return redirect()->route('reservas.index')->with('ok', 'Reserva confirmada.');
}
```
Si cualquier validación lanza excepción, la transacción se revierte: no se crea la reserva (integridad de la HU-006).

## 7. Rutas (`routes/web.php`)

```php
Route::middleware('auth')->group(function () {
    Route::get('/disponibilidad', [DisponibilidadController::class, 'index'])->name('disponibilidad');
    Route::get('/mis-reservas', [ReservaController::class, 'index'])->name('reservas.index');
    Route::post('/reservas', [ReservaController::class, 'store'])->name('reservas.store');
    Route::patch('/reservas/{reserva}/cancelar', [ReservaController::class, 'cancelar'])->name('reservas.cancelar');

    Route::middleware('admin')->prefix('admin')->group(function () {
        Route::resource('/canchas', CanchaController::class)->except(['show', 'destroy']);
        Route::get('/reservas', [Admin\ReservaController::class, 'index'])->name('admin.reservas');
    });
});
```
El middleware `admin` (alias creado en `bootstrap/app.php`) verifica `auth()->user()->esAdmin()`; si no, responde 403.

## 8. Vistas por pantalla
| Pantalla | HU | Contenido |
|---|---|---|
| Login / Registro | 001, 002 | Formularios con mensajes de validación |
| Canchas (admin) | 003, 004 | Tabla + formulario crear/editar |
| Disponibilidad | 005, 006 | Selector de fecha + grilla de bloques por cancha + botón reservar |
| Mis reservas | 007, 008 | Tabla con estado, monto y botón cancelar |
| Reservas del día (admin) | 009 | Filtros fecha/cancha + tabla ordenada por hora |
