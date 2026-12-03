# HU-01 — Registrar Cliente

| Campo | Valor |
|---|---|
| ID | HU-01 |
| Título | Registrar Cliente |
| Módulo | Autenticación y usuarios |
| Actor principal | Visitante |
| Requisitos que cubre | RF-01 |
| Prioridad (MoSCoW) | Must |
| Estimación | 3 puntos de historia — Formulario con varias validaciones y unicidad de correo; flujo conocido. |
| Dependencias | Ninguna |
| Estado | Pendiente |
| Origen | HU-001 (etapa 1, ajustada) |

## Historia

> **Como** visitante del complejo,
> **quiero** registrarme con mis datos,
> **para** poder reservar canchas desde el sistema sin llamar al complejo.

## Análisis previo

- **Dato:** cubre RF-01 y las reglas RN-01, RN-02 del PRD.
- **Inferencia:** Se asigna el rol cliente por defecto.
- **Pendiente de definición:** Verificación del correo por enlace (fuera de alcance).

## Dependencias

- Ninguna.

## Precondiciones

- La persona no tiene sesión iniciada.

## Reglas de negocio

### RN-01 — Correo único
El correo electrónico de cada usuario es único.

### RN-02 — Contraseña segura
La contraseña tiene mínimo 8 caracteres y se almacena cifrada (bcrypt).

## Descripción funcional

La persona completa nombre, correo, teléfono y contraseña con confirmación. El sistema valida campos obligatorios, correo único y contraseña de al menos 8 caracteres. Si todo es válido crea el usuario con rol cliente; si no, muestra el error por campo y no crea nada.

## Criterios de aceptación

### CA-01 — Registro exitoso

**Dado que** el correo no está registrado y los datos son válidos

**Cuando** envía el formulario

**Entonces** se crea un usuario con rol cliente y estado activo

### CA-02 — Correo duplicado

**Dado que** ya existe un usuario con ese correo

**Cuando** intenta registrarse

**Entonces** se rechaza con el mensaje "El correo ya está registrado" y no se crea otro usuario

### CA-03 — Contraseña inválida

**Dado que** la contraseña tiene menos de 8 caracteres o no coincide con su confirmación

**Cuando** envía el formulario

**Entonces** se rechaza con un mensaje claro por campo

### CA-04 — Límite de contraseña

**Dado que** la contraseña tiene exactamente 8 caracteres

**Cuando** envía el formulario

**Entonces** el registro es aceptado

### CA-05 — Contraseña protegida

**Dado que** el registro fue exitoso

**Cuando** se revisa la base de datos

**Entonces** la contraseña no está en texto plano

## Caso exitoso

Entrada (el correo no está registrado y los datos son válidos; envía el formulario) → Validación de las reglas RN-01, RN-02 → Procesamiento → Resultado: se crea un usuario con rol cliente y estado activo.

## Casos de error

| Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|
| Correo ya registrado | Rechazar | Mensaje en el campo correo | Tabla users |
| Contraseña inválida | Rechazar | Mensaje en el campo contraseña | Tabla users |
| Campo obligatorio vacío | Rechazar | Mensaje por campo | Tabla users |

## Integridad / no modificación

Si el registro falla no se crea el usuario ni se inicia sesión.

## Criterios INVEST

- **Independiente:** no depende de otras historias.
- **Negociable:** el detalle de la interfaz puede discutirse; las reglas son las del PRD.
- **Valiosa:** poder reservar canchas desde el sistema sin llamar al complejo.
- **Estimable:** 3 puntos.
- **Pequeña:** sí (≤ 8 puntos).
- **Testeable:** 4 escenarios BDD (1 con esquema y ejemplos).

## Escenarios BDD

- `features/autenticacion.feature` — Registro exitoso de un cliente
- `features/autenticacion.feature` — Rechazar el registro con un correo ya registrado
- `features/autenticacion.feature` — Rechazar contraseñas inválidas en el registro
- `features/autenticacion.feature` — Aceptar una contraseña de exactamente 8 caracteres

