# HU-001 — Registrar Cliente

| Campo | Valor |
|---|---|
| ID | HU-001 |
| Título | Registrar Cliente |
| Módulo | Autenticación y usuarios |
| Actor principal | Cliente (visitante) |
| Prioridad | Pendiente de priorización |
| Estimación | 3 SP — formulario con validaciones y unicidad de correo; flujo conocido en Laravel |
| Dependencias | Ninguna |
| Estado | Pendiente |

## Historia
> **Como** cliente,
> **quiero** registrarme con mis datos,
> **para** poder reservar canchas desde el sistema sin llamar al complejo.

## Análisis previo
- **Dato:** FR-001, BR-001, BR-002 (PRD).
- **Inferencia:** el rol asignado al registrarse es "cliente"; el administrador no se auto-registra.
- **Pendiente:** verificación del correo por enlace (fuera de alcance v1).

## Dependencias
Ninguna: es la puerta de entrada al sistema.

## Precondiciones
- La persona no tiene sesión iniciada.

## Reglas de negocio
### RN-01 — Correo único
No pueden existir dos usuarios con el mismo correo (BR-001).
### RN-02 — Contraseña segura
Mínimo 8 caracteres, confirmada y almacenada con hash (BR-002).

## Descripción funcional
1. El visitante abre el formulario de registro.
2. Ingresa nombre, correo, teléfono, contraseña y confirmación.
3. El sistema valida campos obligatorios, formato de correo, unicidad y contraseña.
4. Si es válido, crea el usuario con rol *cliente* e inicia sesión (o lo envía al login).
5. Si hay error, muestra mensajes por campo y conserva lo escrito (excepto contraseñas).
6. Se actualiza: tabla de usuarios (un registro nuevo).

## Criterios de aceptación
### CA-01 — Registro exitoso
**Dado que** el visitante completa todos los campos con datos válidos y un correo no registrado
**Cuando** envía el formulario
**Entonces** se crea un usuario con rol cliente y accede al sistema.

### CA-02 — Campos obligatorios
**Dado que** falta nombre, correo o contraseña
**Cuando** envía el formulario
**Entonces** se indica el campo faltante y no se crea el usuario.

### CA-03 — Correo duplicado
**Dado que** existe un usuario con ese correo
**Cuando** intenta registrarse
**Entonces** se muestra "el correo ya está registrado" y no se crea otro usuario.

### CA-04 — Contraseña inválida
**Dado que** la contraseña tiene menos de 8 caracteres o no coincide con la confirmación
**Cuando** envía el formulario
**Entonces** se rechaza con mensaje claro.

### CA-05 — Contraseña protegida
**Dado que** el registro fue exitoso
**Cuando** se revisa la base de datos
**Entonces** la contraseña no está en texto plano.

## Caso exitoso
Entrada: Ana Quispe, ana@correo.com, 70000000, clave de 10 caracteres → Validación OK → Se crea usuario (rol cliente) → Ana entra al sistema.

## Casos de error
| Condición | Acción | Resultado | No debe modificarse |
|---|---|---|---|
| Correo repetido | Rechazar | Mensaje en campo correo | Tabla de usuarios |
| Contraseña corta/no coincide | Rechazar | Mensaje en campo contraseña | Tabla de usuarios |
| Campo obligatorio vacío | Rechazar | Mensaje por campo | Tabla de usuarios |

## Integridad
Si el registro falla no se crea el usuario ni queda sesión iniciada.

## Gherkin
```gherkin
Feature: Registrar cliente

  Scenario: Registro exitoso
    Given un visitante sin sesión y un correo no registrado
    When completa el formulario con datos válidos
    Then se crea un usuario con rol cliente

  Scenario: Correo duplicado
    Given existe un usuario con correo "ana@correo.com"
    When un visitante se registra con "ana@correo.com"
    Then se muestra el error de correo ya registrado
    And no se crea un nuevo usuario
```
