# HU-02 — Iniciar Sesión

| Campo | Valor |
|---|---|
| ID | HU-02 |
| Título | Iniciar Sesión |
| Módulo | Autenticación y usuarios |
| Actor principal | Usuario registrado (cliente o administrador) |
| Requisitos que cubre | RF-02 |
| Prioridad (MoSCoW) | Must |
| Estimación | 2 puntos de historia — Autenticación estándar con redirección por rol. |
| Dependencias | HU-01 |
| Estado | Pendiente |
| Origen | HU-002 (etapa 1, ajustada) |

## Historia

> **Como** usuario registrado,
> **quiero** iniciar sesión con mi correo y contraseña,
> **para** acceder de forma segura a las funciones de mi rol.

## Análisis previo

- **Dato:** cubre RF-02 y las reglas RN-03, RN-16 del PRD.
- **Inferencia:** El bloqueo es por dirección de acceso y dura un minuto.
- **Pendiente de definición:** Recuperación de contraseña.

## Dependencias

- HU-01 Registrar Cliente

## Precondiciones

- El usuario existe y está activo.

## Reglas de negocio

### RN-03 — Bloqueo por intentos
Tras 5 intentos fallidos de inicio de sesión en un minuto, se bloquea temporalmente el acceso.

### RN-16 — Usuario inactivo
Un usuario inactivo no puede iniciar sesión.

## Descripción funcional

El usuario ingresa correo y contraseña. El sistema valida las credenciales; si son correctas crea la sesión y lo lleva a su pantalla según el rol. Si no, muestra un mensaje genérico que no revela qué dato falló. Tras 5 intentos fallidos en un minuto bloquea temporalmente el acceso.

## Criterios de aceptación

### CA-01 — Acceso del administrador

**Dado que** existe el administrador con credenciales correctas

**Cuando** inicia sesión

**Entonces** accede al panel de administración

### CA-02 — Acceso de un cliente

**Dado que** existe un cliente con credenciales correctas

**Cuando** inicia sesión

**Entonces** accede a la zona de clientes

### CA-03 — Credenciales incorrectas

**Dado que** la contraseña es incorrecta o el correo no existe

**Cuando** intenta ingresar

**Entonces** ve el mensaje "Credenciales incorrectas" y no se crea sesión

### CA-04 — Bloqueo temporal

**Dado que** hubo 5 intentos fallidos en el último minuto

**Cuando** intenta ingresar otra vez

**Entonces** se rechaza por exceso de intentos y se informa que debe esperar un minuto

### CA-05 — Usuario inactivo

**Dado que** el usuario tiene estado inactivo

**Cuando** intenta ingresar con credenciales correctas

**Entonces** se rechaza con el mensaje "Credenciales incorrectas"

## Caso exitoso

Entrada (existe el administrador con credenciales correctas; inicia sesión) → Validación de las reglas RN-03, RN-16 → Procesamiento → Resultado: accede al panel de administración.

## Casos de error

| Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|
| Credenciales inválidas | Rechazar | Mensaje genérico | Sesiones |
| 5 intentos fallidos | Bloquear | Aviso de espera | Datos del usuario |
| Usuario inactivo | Rechazar | Mensaje genérico | Sesiones |

## Integridad / no modificación

Un inicio de sesión fallido no crea sesión ni modifica datos del usuario.

## Criterios INVEST

- **Independiente:** solo requiere HU-01.
- **Negociable:** el detalle de la interfaz puede discutirse; las reglas son las del PRD.
- **Valiosa:** acceder de forma segura a las funciones de mi rol.
- **Estimable:** 2 puntos.
- **Pequeña:** sí (≤ 8 puntos).
- **Testeable:** 5 escenarios BDD (1 con esquema y ejemplos).

## Escenarios BDD

- `features/autenticacion.feature` — Inicio de sesión del administrador
- `features/autenticacion.feature` — Inicio de sesión de un cliente
- `features/autenticacion.feature` — Rechazar credenciales incorrectas sin revelar cuál dato falló
- `features/autenticacion.feature` — Bloqueo temporal tras 5 intentos fallidos
- `features/autenticacion.feature` — Un usuario inactivo no puede iniciar sesión

