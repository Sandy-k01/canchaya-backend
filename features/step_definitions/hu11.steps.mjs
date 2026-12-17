// Pasos BDD de HU-11. Usan la API en el puerto 8001 y la base de datos canchaya_bdd.
import { Before, Given, When, Then, setDefaultTimeout } from '@cucumber/cucumber';
import assert from 'node:assert/strict';
import { execSync } from 'node:child_process';
import { existsSync, readFileSync } from 'node:fs';
import { randomUUID } from 'node:crypto';

setDefaultTimeout(60_000);
const API = 'http://127.0.0.1:8001/api';
const CLAVE = randomUUID();
const HOY = '2026-12-02';
const MANANA = '2026-12-03';

/** Protección: nunca borrar la base real. */
function baseDePruebas() {
  assert.ok(existsSync('.env.bdd'), 'Falta .env.bdd: ejecuta node features/preparar-env.mjs');
  assert.ok(!existsSync('bootstrap/cache/config.php'), 'Ejecuta antes: php artisan config:clear');
  const nombre = readFileSync('.env.bdd', 'utf8').match(/^DB_DATABASE=(\S+)/m)?.[1];
  assert.ok(nombre?.endsWith('_bdd'), 'DB_DATABASE en .env.bdd debe terminar en _bdd');
  return nombre;
}

Before(function () {
  const env = { ...process.env, APP_ENV: 'bdd', DB_DATABASE: baseDePruebas(), DB_URL: '', BDD_PASSWORD: CLAVE };
  execSync('php artisan migrate:fresh --seed --seeder=BddSeeder --force', { env, stdio: 'pipe' });
  this.tokens = {};
});

async function llamar(ruta, { token, cuerpo } = {}) {
  const r = await fetch(API + ruta, {
    method: cuerpo ? 'POST' : 'GET',
    headers: {
      Accept: 'application/json',
      'Content-Type': 'application/json',
      ...(token && { Authorization: `Bearer ${token}` })
    },
    body: cuerpo && JSON.stringify(cuerpo)
  });
  return { status: r.status, body: await r.json() };
}

async function token(mundo, nombre) {
  if (!mundo.tokens[nombre]) {
    const email = `${nombre.split(' ')[0].toLowerCase()}@bdd.test`;
    const r = await llamar('/login', { cuerpo: { email, password: CLAVE } });
    assert.equal(r.status, 200, '¿Está encendido el servidor de pruebas en el puerto 8001?');
    mundo.tokens[nombre] = r.body.token;
  }
  return mundo.tokens[nombre];
}

async function reservar(mundo, nombre, cancha, fecha, hora, duracion = 1) {
  const t = await token(mundo, nombre);
  const canchas = (await llamar('/canchas', { token: t })).body;
  const { id } = canchas.find((c) => c.nombre === cancha);
  return llamar('/reservas', { token: t, cuerpo: { cancha_id: id, fecha, hora_inicio: hora, duracion } });
}

async function crear(mundo, nombre, cancha, fecha, hora) {
  const r = await reservar(mundo, nombre, cancha, fecha, hora);
  assert.equal(r.status, 201, r.body.message);
  mundo.reserva = r.body;
  mundo.titular = nombre;
}

async function cancelar(mundo, nombre, motivo) {
  mundo.respuesta = await llamar(`/reservas/${mundo.reserva.id}/cancelar`, {
    token: await token(mundo, nombre),
    cuerpo: motivo === undefined ? {} : { motivo }
  });
}

async function actual(mundo) {
  const lista = (await llamar('/reservas', { token: await token(mundo, mundo.titular) })).body;
  return lista.find((r) => r.id === mundo.reserva.id);
}

// Antecedentes
Given(/^que la fecha y hora actual es "2026-12-02 10:00" \(miércoles\)$/, function () {});

Given(/^que el complejo tiene las canchas (.+) activas$/, async function (texto) {
  const canchas = (await llamar('/canchas', { token: await token(this, 'Ana Quispe') })).body;
  for (const [, nombre] of texto.matchAll(/"([^"]+)"/g)) {
    assert.ok(canchas.some((c) => c.nombre === nombre), `Falta ${nombre}`);
  }
});

Given('que los horarios de atención son:', async function (_tabla) {
  const canchas = (await llamar('/canchas', { token: await token(this, 'Ana Quispe') })).body;
  const tenis = canchas.find((c) => c.nombre === 'Tenis 1');
  assert.equal(tenis.horarios.length, 7);
  assert.equal(tenis.horarios[0].hora_apertura, '07:00');
});

// Preparación
Given(/^que "([^"]+)" tiene una reserva confirmada de "([^"]+)" (hoy|mañana) a las (\d\d:\d\d)$/,
  async function (nombre, cancha, dia, hora) {
    await crear(this, nombre, cancha, dia === 'hoy' ? HOY : MANANA, hora);
  });

Given('que {string} tiene una reserva en estado {string}', async function (nombre, estado) {
  assert.equal(estado, 'cancelada');
  await crear(this, nombre, 'Tenis 1', MANANA, '10:00');
  await cancelar(this, nombre, 'Cambio de planes');
  assert.equal(this.respuesta.status, 200);
});

Given('que {string} tiene {int} reservas confirmadas futuras', async function (nombre, cantidad) {
  for (let i = 0; i < cantidad; i++) await crear(this, nombre, 'Tenis 1', MANANA, `${10 + i}:00`);
});

// Acciones
When('{string} cancela esa reserva indicando el motivo {string}', async function (nombre, motivo) {
  await cancelar(this, nombre, motivo);
});

When('{string} intenta cancelar la reserva de {string} indicando el motivo {string}',
  async function (quien, _titular, motivo) {
    await cancelar(this, quien, motivo);
  });

When('{string} intenta cancelarla otra vez indicando el motivo {string}', async function (nombre, motivo) {
  await cancelar(this, nombre, motivo);
});

When('{string} intenta cancelarla sin indicar el motivo', async function (nombre) {
  await cancelar(this, nombre);
});

When(/^"([^"]+)" cancela una de ellas con más de 2 horas de anticipación indicando el motivo "([^"]+)"$/,
  async function (nombre, motivo) {
    await cancelar(this, nombre, motivo);
    assert.equal(this.respuesta.status, 200);
  });

When(/^reserva "([^"]+)" el (\d{4}-\d\d-\d\d) a las (\d\d:\d\d) por (\d) hora$/,
  async function (cancha, fecha, hora, duracion) {
    this.nueva = await reservar(this, this.titular, cancha, fecha, hora, Number(duracion));
  });

// Comprobaciones
Then('el resultado es {string}', async function (resultado) {
  if (resultado === 'reserva cancelada') {
    assert.equal(this.respuesta.status, 200, this.respuesta.body.message);
    assert.equal((await actual(this)).estado, 'cancelada');
  } else {
    assert.equal(this.respuesta.status, 422);
    assert.equal(this.respuesta.body.message, resultado.replace('rechazado: ', ''));
  }
});

Then('se le niega el acceso', function () {
  assert.ok([403, 404].includes(this.respuesta.status));
});

Then('la reserva de {string} sigue confirmada', async function (_nombre) {
  assert.equal((await actual(this)).estado, 'confirmada');
});

Then('ve el mensaje {string}', function (mensaje) {
  assert.equal(this.respuesta.status, 422);
  assert.equal(this.respuesta.body.message, mensaje);
});

Then('la nueva reserva queda confirmada', function () {
  assert.equal(this.nueva.status, 201, this.nueva.body.message);
  assert.equal(this.nueva.body.estado, 'confirmada');
});
