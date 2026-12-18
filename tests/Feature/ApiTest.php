<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    /** Protección: estas pruebas borran la base, solo corren en una base de pruebas. */
    protected function beforeRefreshingDatabase()
    {
        if (! preg_match('/_(test|bdd)$/', (string) DB::connection()->getDatabaseName())) {
            $this->markTestSkipped('Requiere una base que termine en _test o _bdd.');
        }
    }

    private function usuario(string $rol, string $correo): User
    {
        return User::create(['name' => ucfirst($rol), 'email' => $correo, 'rol' => $rol, 'password' => 'clave-de-prueba']);
    }

    private function cancha(string $nombre = 'Tenis 1'): int
    {
        Sanctum::actingAs($this->usuario('admin', uniqid().'@test.local'));
        $datos = ['nombre' => $nombre, 'deporte' => 'Tenis', 'precio_hora' => 50, 'estado' => 'activa'];
        $id = $this->postJson('/api/canchas', $datos)->assertCreated()->json('id');
        $horarios = array_map(fn ($d) => ['dia_semana' => $d, 'hora_apertura' => '07:00', 'hora_cierre' => '22:00'], range(1, 7));
        $this->putJson("/api/canchas/$id/horarios", ['horarios' => $horarios])->assertOk();

        return $id;
    }

    public function test_registro_login_y_logout(): void
    {
        $datos = ['name' => 'Eva', 'email' => 'eva@test.local', 'password' => 'clave-de-prueba', 'password_confirmation' => 'clave-de-prueba'];
        $token = $this->postJson('/api/register', $datos)->assertCreated()->assertJsonPath('user.rol', 'cliente')->json('token');
        $this->postJson('/api/login', ['email' => 'eva@test.local', 'password' => 'incorrecta'])->assertStatus(422);
        $this->postJson('/api/login', ['email' => 'eva@test.local', 'password' => 'clave-de-prueba'])->assertOk();
        $this->withToken($token)->getJson('/api/me')->assertOk();
        $this->withToken($token)->postJson('/api/logout')->assertOk();
    }

    public function test_reservar_consultar_y_cancelar(): void
    {
        $cancha = $this->cancha();
        $cliente = $this->usuario('cliente', 'ana@test.local');
        $fecha = now()->addDays(3)->format('Y-m-d');
        Sanctum::actingAs($cliente);

        $pedido = ['cancha_id' => $cancha, 'fecha' => $fecha, 'hora_inicio' => '10:00', 'duracion' => 1];
        $id = $this->postJson('/api/reservas', $pedido)->assertCreated()->json('id');
        $this->postJson('/api/reservas', $pedido)->assertStatus(422);
        $this->postJson('/api/reservas', ['hora_inicio' => '10:30'] + $pedido)->assertStatus(422);
        $this->postJson('/api/reservas', ['hora_inicio' => '23:00'] + $pedido)->assertStatus(422);
        $this->getJson("/api/reservas?fecha=$fecha&deporte=Tenis&cancha_id=$cancha&estado=confirmada")->assertOk()->assertJsonCount(1);
        $this->getJson("/api/disponibilidad?fecha=$fecha&deporte=Tenis")->assertOk();
        $this->getJson('/api/canchas')->assertOk();
        $this->getJson("/api/canchas/$cancha")->assertOk();

        $this->postJson("/api/reservas/$id/cancelar", [])->assertStatus(422);
        $this->postJson("/api/reservas/$id/cancelar", ['motivo' => 'Cambio de planes'])->assertOk();
        $this->postJson("/api/reservas/$id/cancelar", ['motivo' => 'Otra vez'])->assertStatus(422);
    }

    public function test_funciones_del_administrador(): void
    {
        $cancha = $this->cancha();
        $cliente = $this->usuario('cliente', 'luis@test.local');
        $admin = $this->usuario('admin', 'jefa@test.local');
        $fecha = now()->addDays(3)->format('Y-m-d');
        Sanctum::actingAs($admin);

        $this->postJson('/api/reservas', ['cancha_id' => $cancha, 'fecha' => $fecha, 'hora_inicio' => '11:00', 'duracion' => 2, 'user_id' => $cliente->id])->assertCreated();
        $this->getJson("/api/reservas?desde=$fecha&hasta=$fecha&cliente=luis")->assertOk()->assertJsonCount(1);
        $this->getJson('/api/clientes?buscar=luis')->assertOk()->assertJsonCount(1);
        $this->getJson("/api/reportes/ocupacion?desde=$fecha&hasta=$fecha")->assertOk();
        $this->getJson("/api/disponibilidad?fecha=$fecha")->assertOk();
        $this->putJson("/api/canchas/$cancha", ['nombre' => 'Tenis 1', 'deporte' => 'Tenis', 'precio_hora' => 60, 'estado' => 'mantenimiento'])->assertStatus(422);
        $this->putJson("/api/canchas/$cancha/horarios", ['horarios' => []])->assertStatus(422);

        Sanctum::actingAs($cliente);
        $this->getJson('/api/clientes')->assertForbidden();
        $this->getJson('/api/reportes/ocupacion')->assertForbidden();
    }
}
