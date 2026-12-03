# HU-002 — Iniciar Sesión

| Campo | Valor |
|---|---|
| ID | HU-002 |
| Título | Iniciar Sesión |
| Módulo | Autenticación y usuarios |
| Actor principal | Cliente / Administrador |
| Prioridad | Pendiente de priorización |
| Estimación | 2 SP — autenticación estándar de Laravel con redirección por rol |
| Dependencias | HU-001 Registrar Cliente (necesita usuarios existentes) |
| Estado | Pendiente |

## Historia
> **Como** usuario registrado,
> **quiero** iniciar sesión con mi correo y contraseña,
> **para** acceder de forma segura a las funciones de mi rol.

## Análisis previo
- **Dato:** FR-002, BR-011.
- **Inferencia:** el administrador existe previamente (creado por seeder).
- **Pendiente:** recuperación de contraseña.

## Dependencias
- HU-001: sin usuarios registrados no hay quién inicie sesión.

## Precondiciones
- El usuario existe en el sistema y no tiene sesión activa.

## Reglas de negocio
### RN-01 — Bloqueo por intentos
Tras 5 intentos fallidos se bloquea el acceso temporalmente (BR-011).
### RN-02 — Acceso por rol
Cliente ve su zona; administrador ve el panel de gestión (BR-014).

## Descripción funcional
1. Ingresa correo y contraseña.
2. El sistema valida credenciales.
3. Éxito: crea sesión y redirige según rol.
4. Error: mensaje genérico "credenciales incorrectas" (no revela cuál dato falló).
5. El cierre de sesión invalida la sesión y vuelve al login.

## Criterios de aceptación
### CA-01 — Acceso exitoso
**Dado que** el usuario existe y ingresa credenciales correctas
**Cuando** envía el formulario
**Entonces** inicia sesión y es redirigido a su pantalla según rol.

### CA-02 — Credenciales incorrectas
**Dado que** la contraseña es incorrecta
**Cuando** intenta ingresar
**Entonces** se muestra error genérico y no se crea sesión.

### CA-03 — Bloqueo temporal
**Dado que** hubo 5 intentos fallidos seguidos
**Cuando** intenta un sexto intento
**Entonces** se bloquea temporalmente e informa el tiempo de espera.

### CA-04 — Cierre de sesión
**Dado que** hay sesión iniciada
**Cuando** pulsa "Cerrar sesión"
**Entonces** vuelve al login y no puede abrir páginas protegidas.

### CA-05 — Rutas protegidas
**Dado que** no hay sesión
**Cuando** abre una URL protegida
**Entonces** es redirigido al login.

## Caso exitoso
Entrada: admin@canchaya.com + clave correcta → Validación OK → Sesión creada → Redirigido al panel del administrador.

## Casos de error
| Condición | Acción | Resultado | No debe modificarse |
|---|---|---|---|
| Credenciales inválidas | Rechazar | Mensaje genérico | Sesión (no se crea) |
| 5 fallos seguidos | Bloquear | Mensaje de espera | Datos del usuario |
| Acceso sin sesión a ruta protegida | Redirigir | Pantalla de login | Datos de la ruta |

## Integridad
Un inicio de sesión fallido no crea sesión ni altera datos del usuario.

## Gherkin
```gherkin
Feature: Iniciar sesión

  Scenario: Acceso exitoso
    Given un cliente registrado
    When ingresa sus credenciales correctas
    Then accede a su zona del sistema

  Scenario: Bloqueo tras intentos fallidos
    Given un usuario con 5 intentos fallidos
    When intenta ingresar nuevamente
    Then el sistema bloquea temporalmente el acceso
```
