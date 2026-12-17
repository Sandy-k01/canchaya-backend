# Historias de usuario — CanchaYa

Documento consolidado de las 15 historias de usuario (formato *Como … quiero … para …*), con identificador, requisito que cubre (RF-xx), prioridad MoSCoW, estimación en puntos de historia, criterios de aceptación y escenarios BDD. Cada historia también está en un archivo propio dentro de `docs/historias-usuario/`. Este documento **continúa** las 9 historias de la etapa 1 (`docs/etapa-1/historias-usuario/`, numeradas HU-001 a HU-009): 9 se conservaron y ajustaron y 6 son nuevas (columna *Etapa 1*).

## Resumen

| ID | Historia | Actor | RF | MoSCoW | Puntos | Depende de | Escenarios BDD | Etapa 1 |
|---|---|---|---|---|---|---|---|---|
| HU-01 | Registrar Cliente | Visitante | RF-01 | Must | 3 | — | 4 | HU-001 |
| HU-02 | Iniciar Sesión | Usuario registrado (cliente o administrador) | RF-02 | Must | 2 | HU-01 | 5 | HU-002 |
| HU-03 | Cerrar Sesión | Usuario con sesión iniciada | RF-02 | Should | 1 | HU-02 | 1 | Nueva |
| HU-04 | Registrar Cancha | Administrador | RF-03 | Must | 3 | HU-02 | 5 | HU-003 |
| HU-05 | Actualizar Cancha | Administrador | RF-04 | Must | 3 | HU-04, HU-09 | 4 | HU-004 |
| HU-06 | Definir Horarios de una Cancha | Administrador | RF-05 | Must | 5 | HU-04 | 5 | Nueva |
| HU-07 | Consultar Canchas por Deporte | Cliente | RF-06 | Must | 2 | HU-02, HU-04 | 4 | Nueva |
| HU-08 | Consultar Disponibilidad | Cliente | RF-07 | Must | 5 | HU-02, HU-06, HU-07 | 5 | HU-005 |
| HU-09 | Reservar Cancha | Cliente | RF-08 | Must | 8 | HU-02, HU-06, HU-08 | 10 | HU-006 |
| HU-10 | Consultar Mis Reservas | Cliente | RF-09 | Should | 2 | HU-02, HU-09 | 3 | HU-007 |
| HU-11 | Cancelar Reserva | Cliente | RF-10 | Must | 3 | HU-09, HU-10 | 5 | HU-008 |
| HU-12 | Consultar Reservas del Día | Administrador | RF-11 | Should | 3 | HU-02, HU-09 | 4 | HU-009 |
| HU-13 | Consultar Ocupación de Canchas | Administrador | RF-12 | Could | 5 | HU-06, HU-09 | 4 | Nueva |
| HU-14 | Ver Detalle de una Cancha | Cliente | RF-06 | Should | 2 | HU-04, HU-06 | 2 | Nueva |
| HU-15 | Cancelar una Reserva como Administrador | Administrador | RF-10 | Could | 3 | HU-09, HU-12 | 2 | Nueva |

**Total:** 15 historias, 50 puntos. Must: 9; Should: 4; Could: 2. Won't (fuera de esta versión): pagos en línea, notificaciones y aplicación móvil nativa.

---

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



---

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



---

# HU-03 — Cerrar Sesión

| Campo | Valor |
|---|---|
| ID | HU-03 |
| Título | Cerrar Sesión |
| Módulo | Autenticación y usuarios |
| Actor principal | Usuario con sesión iniciada |
| Requisitos que cubre | RF-02 |
| Prioridad (MoSCoW) | Should |
| Estimación | 1 puntos de historia — Acción simple que invalida el token de sesión. |
| Dependencias | HU-02 |
| Estado | Pendiente |
| Origen | Nueva en la etapa 2 |

## Historia

> **Como** usuario con sesión iniciada,
> **quiero** cerrar mi sesión,
> **para** proteger mi cuenta cuando uso un equipo compartido.

## Análisis previo

- **Dato:** cubre RF-02 y las reglas RN-14 del PRD.
- **Inferencia:** Ninguna.
- **Pendiente de definición:** Ninguno.

## Dependencias

- HU-02 Iniciar Sesión

## Precondiciones

- El usuario tiene la sesión iniciada.

## Reglas de negocio

### RN-14 — Reservas propias
Un cliente solo ve y cancela sus propias reservas.

## Descripción funcional

El usuario pulsa "Cerrar sesión". El sistema invalida su sesión y lo lleva a la pantalla de inicio de sesión. Desde ese momento las páginas protegidas le exigen iniciar sesión otra vez.

## Criterios de aceptación

### CA-01 — Cierre exitoso

**Dado que** el usuario tiene la sesión iniciada

**Cuando** pulsa "Cerrar sesión"

**Entonces** vuelve a la pantalla de inicio de sesión

### CA-02 — Páginas protegidas

**Dado que** el usuario cerró su sesión

**Cuando** intenta abrir "Mis reservas"

**Entonces** es redirigido al inicio de sesión

### CA-03 — Sesión invalidada

**Dado que** el usuario cerró su sesión

**Cuando** se usa su sesión anterior

**Entonces** el sistema la rechaza

## Caso exitoso

Entrada (el usuario tiene la sesión iniciada; pulsa "Cerrar sesión") → Validación de las reglas RN-14 → Procesamiento → Resultado: vuelve a la pantalla de inicio de sesión.

## Casos de error

| Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|
| Sesión ya inválida | Redirigir al inicio de sesión | Pantalla de login | Datos de reservas |

## Integridad / no modificación

Cerrar sesión no modifica ningún dato de negocio.

## Criterios INVEST

- **Independiente:** solo requiere HU-02.
- **Negociable:** el detalle de la interfaz puede discutirse; las reglas son las del PRD.
- **Valiosa:** proteger mi cuenta cuando uso un equipo compartido.
- **Estimable:** 1 puntos.
- **Pequeña:** sí (≤ 8 puntos).
- **Testeable:** 1 escenarios BDD (0 con esquema y ejemplos).

## Escenarios BDD

- `features/autenticacion.feature` — Cerrar sesión impide el acceso a páginas protegidas



---

# HU-04 — Registrar Cancha

| Campo | Valor |
|---|---|
| ID | HU-04 |
| Título | Registrar Cancha |
| Módulo | Gestión de canchas |
| Actor principal | Administrador |
| Requisitos que cubre | RF-03 |
| Prioridad (MoSCoW) | Must |
| Estimación | 3 puntos de historia — CRUD básico con validaciones y catálogo de deportes. |
| Dependencias | HU-02 |
| Estado | Pendiente |
| Origen | HU-003 (etapa 1, ajustada) |

## Historia

> **Como** administrador,
> **quiero** registrar una cancha con su deporte, superficie, capacidad y precio por hora,
> **para** que los clientes puedan encontrarla y reservarla.

## Análisis previo

- **Dato:** cubre RF-03 y las reglas RN-04, RN-17, RN-18 del PRD.
- **Inferencia:** Los deportes del catálogo son Fútbol, Básquet y Tenis.
- **Pendiente de definición:** Alta de nuevos deportes desde la interfaz.

## Dependencias

- HU-02 Iniciar Sesión

## Precondiciones

- El administrador tiene la sesión iniciada.
- El deporte existe en el catálogo.

## Reglas de negocio

### RN-04 — Datos de la cancha
Cada cancha pertenece a un solo deporte, su nombre es único y su precio por hora es mayor que 0.

### RN-17 — Funciones del administrador
Solo el administrador gestiona canchas y horarios y ve las reservas de todos los clientes.

### RN-18 — Auditoría
Se registra qué administrador crea o modifica canchas y horarios (created_by, updated_by) y quién cancela una reserva, con su motivo opcional (cancelada_por, motivo_cancelacion).

## Descripción funcional

El administrador ingresa nombre, deporte (del catálogo), superficie, capacidad de jugadores y precio por hora. El sistema valida nombre único, deporte existente y precio mayor que 0, y crea la cancha en estado activa.

## Criterios de aceptación

### CA-01 — Registro exitoso

**Dado que** el administrador ingresa un nombre nuevo, un deporte existente y un precio mayor que 0

**Cuando** guarda

**Entonces** la cancha queda registrada con estado activa y aparece en el listado de su deporte; se registra al administrador como quien la creó

### CA-02 — Nombre repetido

**Dado que** ya existe una cancha con ese nombre

**Cuando** intenta registrar otra igual

**Entonces** se rechaza y el complejo conserva sus canchas

### CA-03 — Precio inválido

**Dado que** el precio es 0, negativo o no numérico

**Cuando** guarda

**Entonces** se rechaza con un mensaje claro

### CA-04 — Deporte inexistente

**Dado que** el deporte no está en el catálogo

**Cuando** guarda

**Entonces** se rechaza con el mensaje "El deporte seleccionado no existe"

### CA-05 — Acceso restringido

**Dado que** un cliente tiene la sesión iniciada

**Cuando** intenta abrir el registro de canchas

**Entonces** se le niega el acceso

## Caso exitoso

Entrada (el administrador ingresa un nombre nuevo, un deporte existente y un precio mayor que 0; guarda) → Validación de las reglas RN-04, RN-17, RN-18 → Procesamiento → Resultado: la cancha queda registrada con estado activa y aparece en el listado de su deporte; se registra al administrador como quien la creó.

## Casos de error

| Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|
| Nombre repetido | Rechazar | Mensaje en nombre | Tabla canchas |
| Precio inválido | Rechazar | Mensaje en precio | Tabla canchas |
| Rol sin permiso | Denegar | Acceso denegado | Tabla canchas |

## Integridad / no modificación

Ante cualquier error no se crea una cancha parcial.

## Criterios INVEST

- **Independiente:** solo requiere HU-02.
- **Negociable:** el detalle de la interfaz puede discutirse; las reglas son las del PRD.
- **Valiosa:** que los clientes puedan encontrarla y reservarla.
- **Estimable:** 3 puntos.
- **Pequeña:** sí (≤ 8 puntos).
- **Testeable:** 5 escenarios BDD (1 con esquema y ejemplos).

## Escenarios BDD

- `features/canchas.feature` — Registrar una cancha nueva de un deporte existente
- `features/canchas.feature` — Rechazar una cancha con nombre repetido
- `features/canchas.feature` — Rechazar un precio por hora inválido
- `features/canchas.feature` — Rechazar una cancha de un deporte inexistente
- `features/canchas.feature` — Un cliente no puede registrar canchas



---

# HU-05 — Actualizar Cancha

| Campo | Valor |
|---|---|
| ID | HU-05 |
| Título | Actualizar Cancha |
| Módulo | Gestión de canchas |
| Actor principal | Administrador |
| Requisitos que cubre | RF-04 |
| Prioridad (MoSCoW) | Must |
| Estimación | 3 puntos de historia — Edición más una regla que consulta reservas futuras. |
| Dependencias | HU-04, HU-09 |
| Estado | Pendiente |
| Origen | HU-004 (etapa 1, ajustada) |

## Historia

> **Como** administrador,
> **quiero** modificar los datos y el estado de una cancha,
> **para** mantener los precios al día y retirar canchas en mantenimiento sin perder el historial.

## Análisis previo

- **Dato:** cubre RF-04 y las reglas RN-04, RN-12, RN-13, RN-18 del PRD.
- **Inferencia:** Los clientes afectados no se notifican (fuera de alcance).
- **Pendiente de definición:** Aviso a clientes cuando se cancela por mantenimiento.

## Dependencias

- HU-04 Registrar Cancha
- HU-09 Reservar Cancha

## Precondiciones

- La cancha existe.
- El administrador tiene la sesión iniciada.

## Reglas de negocio

### RN-04 — Datos de la cancha
Cada cancha pertenece a un solo deporte, su nombre es único y su precio por hora es mayor que 0.

### RN-12 — Monto congelado
Monto = precio por hora x horas reservadas, y se guarda en la reserva; un cambio posterior de precio no lo altera.

### RN-13 — Canchas no se eliminan
Una cancha con reservas futuras confirmadas no puede pasar a mantenimiento o inactiva; las canchas no se borran, se inactivan.

### RN-18 — Auditoría
Se registra qué administrador crea o modifica canchas y horarios (created_by, updated_by) y quién cancela una reserva, con su motivo opcional (cancelada_por, motivo_cancelacion).

## Descripción funcional

El administrador edita nombre, superficie, capacidad, precio o estado de una cancha. Al pasarla a mantenimiento o inactiva, el sistema revisa que no tenga reservas futuras confirmadas. Un cambio de precio solo afecta las reservas nuevas.

## Criterios de aceptación

### CA-01 — Cambio de precio

**Dado que** el administrador cambia el precio por hora

**Cuando** guarda

**Entonces** las nuevas reservas usan el precio nuevo y las existentes conservan su monto; se registra al administrador como quien la modificó

### CA-02 — Mantenimiento sin reservas

**Dado que** la cancha no tiene reservas futuras confirmadas

**Cuando** la pasa a mantenimiento

**Entonces** deja de aparecer entre las canchas reservables

### CA-03 — Mantenimiento con reservas

**Dado que** la cancha tiene reservas futuras confirmadas

**Cuando** intenta pasarla a mantenimiento

**Entonces** se rechaza con el mensaje "La cancha tiene reservas futuras confirmadas" y sigue activa

### CA-04 — Nombre repetido

**Dado que** el nuevo nombre pertenece a otra cancha

**Cuando** guarda

**Entonces** se rechaza y conserva su nombre

## Caso exitoso

Entrada (el administrador cambia el precio por hora; guarda) → Validación de las reglas RN-04, RN-12, RN-13, RN-18 → Procesamiento → Resultado: las nuevas reservas usan el precio nuevo y las existentes conservan su monto; se registra al administrador como quien la modificó.

## Casos de error

| Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|
| Cambio de estado con reservas futuras | Rechazar | Mensaje de reservas pendientes | Estado de la cancha |
| Nombre duplicado | Rechazar | Mensaje en nombre | Datos de la cancha |

## Integridad / no modificación

Si el cambio falla, la cancha conserva todos sus valores y no se modifican reservas.

## Criterios INVEST

- **Independiente:** solo requiere HU-04, HU-09.
- **Negociable:** el detalle de la interfaz puede discutirse; las reglas son las del PRD.
- **Valiosa:** mantener los precios al día y retirar canchas en mantenimiento sin perder el historial.
- **Estimable:** 3 puntos.
- **Pequeña:** sí (≤ 8 puntos).
- **Testeable:** 4 escenarios BDD (0 con esquema y ejemplos).

## Escenarios BDD

- `features/canchas.feature` — Cambiar el precio no altera el monto de las reservas existentes
- `features/canchas.feature` — Pasar a mantenimiento una cancha sin reservas futuras
- `features/canchas.feature` — Rechazar el mantenimiento de una cancha con reservas futuras
- `features/canchas.feature` — Rechazar renombrar una cancha con el nombre de otra



---

# HU-06 — Definir Horarios de una Cancha

| Campo | Valor |
|---|---|
| ID | HU-06 |
| Título | Definir Horarios de una Cancha |
| Módulo | Gestión de canchas |
| Actor principal | Administrador |
| Requisitos que cubre | RF-05 |
| Prioridad (MoSCoW) | Must |
| Estimación | 5 puntos de historia — Horario por día de la semana y regla de consistencia con reservas existentes. |
| Dependencias | HU-04 |
| Estado | Pendiente |
| Origen | Nueva en la etapa 2 |

## Historia

> **Como** administrador,
> **quiero** definir el horario de atención de cada cancha para cada día de la semana,
> **para** que los clientes solo reserven cuando la cancha atiende.

## Análisis previo

- **Dato:** cubre RF-05 y las reglas RN-05, RN-15, RN-17, RN-18 del PRD.
- **Inferencia:** Un solo tramo horario por día (sin descansos intermedios).
- **Pendiente de definición:** Horarios excepcionales por feriados.

## Dependencias

- HU-04 Registrar Cancha

## Precondiciones

- La cancha existe.
- El administrador tiene la sesión iniciada.

## Reglas de negocio

### RN-05 — Horario por cancha y día
Cada cancha tiene un horario de atención por día de la semana; solo se reserva dentro de él. Un día sin horario significa cancha cerrada.

### RN-15 — Consistencia de horarios
No se puede cambiar el horario de un día si deja reservas confirmadas futuras fuera del nuevo horario.

### RN-17 — Funciones del administrador
Solo el administrador gestiona canchas y horarios y ve las reservas de todos los clientes.

### RN-18 — Auditoría
Se registra qué administrador crea o modifica canchas y horarios (created_by, updated_by) y quién cancela una reserva, con su motivo opcional (cancelada_por, motivo_cancelacion).

## Descripción funcional

Para cada cancha y día, el administrador fija hora de apertura y de cierre (horas exactas, cierre posterior a apertura) o deja el día sin horario para cerrar la cancha. Si el cambio dejara reservas confirmadas fuera del nuevo horario, se rechaza.

## Criterios de aceptación

### CA-01 — Definir horario

**Dado que** el administrador define un día con apertura y cierre válidos

**Cuando** guarda

**Entonces** el horario de ese día queda registrado y se registra al administrador como quien lo definió

### CA-02 — Cierre inválido

**Dado que** el cierre es igual o anterior a la apertura

**Cuando** guarda

**Entonces** se rechaza con el mensaje "La hora de cierre debe ser posterior a la de apertura"

### CA-03 — Horas no exactas

**Dado que** una hora tiene minutos distintos de cero

**Cuando** guarda

**Entonces** se rechaza con el mensaje "Las horas deben ser exactas"

### CA-04 — Cerrar un día

**Dado que** la cancha no tiene reservas confirmadas futuras ese día

**Cuando** elimina el horario del día

**Entonces** la cancha figura como cerrada ese día

### CA-05 — Reservas fuera del nuevo horario

**Dado que** hay reservas confirmadas que quedarían fuera

**Cuando** cambia el horario

**Entonces** se rechaza y el horario anterior se conserva

## Caso exitoso

Entrada (el administrador define un día con apertura y cierre válidos; guarda) → Validación de las reglas RN-05, RN-15, RN-17, RN-18 → Procesamiento → Resultado: el horario de ese día queda registrado y se registra al administrador como quien lo definió.

## Casos de error

| Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|
| Cierre <= apertura | Rechazar | Mensaje en cierre | Tabla horarios_cancha |
| Reservas fuera del nuevo horario | Rechazar | Mensaje de reservas afectadas | Horario anterior |

## Integridad / no modificación

Si el cambio se rechaza, el horario anterior permanece intacto.

## Criterios INVEST

- **Independiente:** solo requiere HU-04.
- **Negociable:** el detalle de la interfaz puede discutirse; las reglas son las del PRD.
- **Valiosa:** que los clientes solo reserven cuando la cancha atiende.
- **Estimable:** 5 puntos.
- **Pequeña:** sí (≤ 8 puntos).
- **Testeable:** 5 escenarios BDD (2 con esquema y ejemplos).

## Escenarios BDD

- `features/canchas.feature` — Definir el horario de atención de una cancha por día
- `features/canchas.feature` — Rechazar un horario donde el cierre no es posterior a la apertura
- `features/canchas.feature` — Rechazar horas que no son exactas
- `features/canchas.feature` — Cerrar una cancha un día de la semana
- `features/canchas.feature` — Rechazar un horario que deja reservas confirmadas fuera



---

# HU-07 — Consultar Canchas por Deporte

| Campo | Valor |
|---|---|
| ID | HU-07 |
| Título | Consultar Canchas por Deporte |
| Módulo | Consulta de canchas |
| Actor principal | Cliente |
| Requisitos que cubre | RF-06 |
| Prioridad (MoSCoW) | Must |
| Estimación | 2 puntos de historia — Listado filtrado por deporte. |
| Dependencias | HU-02, HU-04 |
| Estado | Pendiente |
| Origen | Nueva en la etapa 2 |

## Historia

> **Como** cliente,
> **quiero** ver las canchas de cada deporte con su superficie y precio por hora,
> **para** elegir en qué cancha quiero jugar.

## Análisis previo

- **Dato:** cubre RF-06 y las reglas RN-04, RN-08 del PRD.
- **Inferencia:** Ninguna.
- **Pendiente de definición:** Ninguno.

## Dependencias

- HU-02 Iniciar Sesión
- HU-04 Registrar Cancha

## Precondiciones

- El cliente tiene la sesión iniciada.

## Reglas de negocio

### RN-04 — Datos de la cancha
Cada cancha pertenece a un solo deporte, su nombre es único y su precio por hora es mayor que 0.

### RN-08 — Cancha reservable
Solo las canchas en estado "activa" se pueden reservar.

## Descripción funcional

El cliente elige un deporte y el sistema lista las canchas activas de ese deporte con su superficie y precio por hora. Si no hay canchas disponibles, muestra un mensaje.

## Criterios de aceptación

### CA-01 — Canchas de un deporte

**Dado que** el deporte tiene canchas activas

**Cuando** el cliente lo consulta

**Entonces** ve cada cancha con su superficie y precio por hora

### CA-02 — Dos canchas por deporte

**Dado que** el complejo tiene Fútbol, Básquet y Tenis

**Cuando** consulta cada deporte

**Entonces** ve 2 canchas en cada uno

### CA-03 — Cancha en mantenimiento

**Dado que** una cancha está en mantenimiento

**Cuando** consulta su deporte

**Entonces** esa cancha no aparece

### CA-04 — Sin canchas

**Dado que** no hay canchas activas del deporte

**Cuando** lo consulta

**Entonces** ve "No hay canchas disponibles para este deporte"

## Caso exitoso

Entrada (el deporte tiene canchas activas; el cliente lo consulta) → Validación de las reglas RN-04, RN-08 → Procesamiento → Resultado: ve cada cancha con su superficie y precio por hora.

## Casos de error

| Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|
| Deporte sin canchas activas | Informar | Mensaje vacío | Canchas |

## Integridad / no modificación

Operación de solo lectura.

## Criterios INVEST

- **Independiente:** solo requiere HU-02, HU-04.
- **Negociable:** el detalle de la interfaz puede discutirse; las reglas son las del PRD.
- **Valiosa:** elegir en qué cancha quiero jugar.
- **Estimable:** 2 puntos.
- **Pequeña:** sí (≤ 8 puntos).
- **Testeable:** 4 escenarios BDD (1 con esquema y ejemplos).

## Escenarios BDD

- `features/canchas.feature` — Ver las canchas de un deporte
- `features/canchas.feature` — Cada deporte del complejo tiene dos canchas
- `features/canchas.feature` — Las canchas en mantenimiento no se ofrecen al cliente
- `features/canchas.feature` — Deporte sin canchas disponibles



---

# HU-08 — Consultar Disponibilidad

| Campo | Valor |
|---|---|
| ID | HU-08 |
| Título | Consultar Disponibilidad |
| Módulo | Reservas |
| Actor principal | Cliente |
| Requisitos que cubre | RF-07 |
| Prioridad (MoSCoW) | Must |
| Estimación | 5 puntos de historia — Cruza horario de la cancha con reservas confirmadas para armar bloques. |
| Dependencias | HU-02, HU-06, HU-07 |
| Estado | Pendiente |
| Origen | HU-005 (etapa 1, ajustada) |

## Historia

> **Como** cliente,
> **quiero** ver qué horarios están libres u ocupados en una cancha para una fecha,
> **para** elegir cuándo jugar sin consultar por teléfono.

## Análisis previo

- **Dato:** cubre RF-07 y las reglas RN-05, RN-07, RN-08, RN-09 del PRD.
- **Inferencia:** Ninguna.
- **Pendiente de definición:** Ninguno.

## Dependencias

- HU-02 Iniciar Sesión
- HU-06 Definir Horarios de una Cancha
- HU-07 Consultar Canchas por Deporte

## Precondiciones

- El cliente tiene la sesión iniciada.
- La cancha existe.

## Reglas de negocio

### RN-05 — Horario por cancha y día
Cada cancha tiene un horario de atención por día de la semana; solo se reserva dentro de él. Un día sin horario significa cancha cerrada.

### RN-07 — Sin solapes
No pueden existir dos reservas confirmadas que se solapen en la misma cancha y fecha. Las canceladas liberan el horario.

### RN-08 — Cancha reservable
Solo las canchas en estado "activa" se pueden reservar.

### RN-09 — Sin reservas en el pasado
No se puede reservar en una fecha y hora que ya pasaron.

## Descripción funcional

El cliente elige cancha y fecha. El sistema muestra bloques de una hora dentro del horario de la cancha ese día, marcando los ocupados por reservas confirmadas. Si la cancha está cerrada, en mantenimiento o la fecha ya pasó, informa el motivo.

## Criterios de aceptación

### CA-01 — Bloques libres y ocupados

**Dado que** la cancha tiene reservas confirmadas ese día

**Cuando** se consulta la fecha

**Entonces** se ven los bloques del horario, con los reservados como ocupados

### CA-02 — Reserva cancelada

**Dado que** una reserva fue cancelada

**Cuando** se consulta la fecha

**Entonces** su bloque aparece libre

### CA-03 — Cancha cerrada

**Dado que** la cancha no atiende ese día

**Cuando** se consulta la fecha

**Entonces** se muestra "La cancha está cerrada ese día" sin bloques

### CA-04 — Fecha pasada

**Dado que** la fecha es anterior a hoy

**Cuando** se consulta

**Entonces** se muestra "No se puede reservar en una fecha pasada"

### CA-05 — Cancha en mantenimiento

**Dado que** la cancha está en mantenimiento

**Cuando** se consulta

**Entonces** se muestra "La cancha no está disponible"

## Caso exitoso

Entrada (la cancha tiene reservas confirmadas ese día; se consulta la fecha) → Validación de las reglas RN-05, RN-07, RN-08, RN-09 → Procesamiento → Resultado: se ven los bloques del horario, con los reservados como ocupados.

## Casos de error

| Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|
| Fecha pasada | Rechazar la consulta | Mensaje | Reservas |
| Cancha no disponible | Informar | Mensaje | Reservas |

## Integridad / no modificación

Operación de solo lectura.

## Criterios INVEST

- **Independiente:** solo requiere HU-02, HU-06, HU-07.
- **Negociable:** el detalle de la interfaz puede discutirse; las reglas son las del PRD.
- **Valiosa:** elegir cuándo jugar sin consultar por teléfono.
- **Estimable:** 5 puntos.
- **Pequeña:** sí (≤ 8 puntos).
- **Testeable:** 5 escenarios BDD (0 con esquema y ejemplos).

## Escenarios BDD

- `features/reservas.feature` — Ver los bloques libres y ocupados de una cancha
- `features/reservas.feature` — Una reserva cancelada libera su horario
- `features/reservas.feature` — Una cancha cerrada ese día no muestra bloques
- `features/reservas.feature` — Rechazar la consulta de una fecha pasada
- `features/reservas.feature` — Una cancha en mantenimiento no ofrece disponibilidad



---

# HU-09 — Reservar Cancha

| Campo | Valor |
|---|---|
| ID | HU-09 |
| Título | Reservar Cancha |
| Módulo | Reservas |
| Actor principal | Cliente |
| Requisitos que cubre | RF-08 |
| Prioridad (MoSCoW) | Must |
| Estimación | 8 puntos de historia — Muchas reglas de negocio, cálculo de monto y control de concurrencia. |
| Dependencias | HU-02, HU-06, HU-08 |
| Estado | Pendiente |
| Origen | HU-006 (etapa 1, ajustada) |

## Historia

> **Como** cliente,
> **quiero** reservar una cancha en una fecha y hora libres, por 1 o 2 horas,
> **para** asegurar mi horario de juego.

## Análisis previo

- **Dato:** cubre RF-08 y las reglas RN-05, RN-06, RN-07, RN-08, RN-09, RN-10, RN-12 del PRD.
- **Inferencia:** El pago se hace en el local; la reserva queda confirmada de inmediato.
- **Pendiente de definición:** Confirmación por correo o mensaje.

## Dependencias

- HU-02 Iniciar Sesión
- HU-06 Definir Horarios de una Cancha
- HU-08 Consultar Disponibilidad

## Precondiciones

- El cliente tiene la sesión iniciada.
- La cancha está activa y el bloque está libre.

## Reglas de negocio

### RN-05 — Horario por cancha y día
Cada cancha tiene un horario de atención por día de la semana; solo se reserva dentro de él. Un día sin horario significa cancha cerrada.

### RN-06 — Reserva por horas
La reserva empieza en una hora exacta y dura 1 o 2 horas.

### RN-07 — Sin solapes
No pueden existir dos reservas confirmadas que se solapen en la misma cancha y fecha. Las canceladas liberan el horario.

### RN-08 — Cancha reservable
Solo las canchas en estado "activa" se pueden reservar.

### RN-09 — Sin reservas en el pasado
No se puede reservar en una fecha y hora que ya pasaron.

### RN-10 — Límite por cliente
Un cliente puede tener como máximo 3 reservas confirmadas futuras.

### RN-12 — Monto congelado
Monto = precio por hora x horas reservadas, y se guarda en la reserva; un cambio posterior de precio no lo altera.

## Descripción funcional

El cliente elige cancha, fecha, hora de inicio y duración. El sistema valida horario de la cancha, hora exacta, duración, que no esté en el pasado, que no se solape, que la cancha esté activa y que el cliente tenga menos de 3 reservas futuras. Si todo es válido, registra la reserva confirmada con el monto calculado.

## Criterios de aceptación

### CA-01 — Reserva exitosa

**Dado que** la cancha está libre y el cliente cumple las reglas

**Cuando** reserva 16:00 por 2 horas

**Entonces** se crea una reserva confirmada con monto = precio por hora x 2

### CA-02 — Horario ocupado

**Dado que** existe una reserva confirmada que se solapa

**Cuando** el cliente intenta reservar

**Entonces** se rechaza con "Horario no disponible"

### CA-03 — Reserva contigua

**Dado que** una reserva termina a las 20:00

**Cuando** otro cliente reserva desde las 20:00

**Entonces** la reserva se acepta

### CA-04 — Fuera de horario

**Dado que** el bloque queda fuera del horario de la cancha o la cancha está cerrada ese día

**Cuando** intenta reservar

**Entonces** se rechaza con el mensaje correspondiente

### CA-05 — Duración inválida

**Dado que** la duración no es de 1 ni de 2 horas

**Cuando** intenta reservar

**Entonces** se rechaza con "La duración debe ser de 1 o 2 horas"

### CA-06 — Hora no exacta

**Dado que** la hora de inicio tiene minutos

**Cuando** intenta reservar

**Entonces** se rechaza con "La reserva debe iniciar en una hora exacta"

### CA-07 — Límite de 3

**Dado que** el cliente tiene 3 reservas confirmadas futuras

**Cuando** intenta una cuarta

**Entonces** se rechaza con "Alcanzaste el máximo de 3 reservas futuras"

### CA-08 — Cancha en mantenimiento

**Dado que** la cancha no está activa

**Cuando** intenta reservar

**Entonces** se rechaza con "La cancha no está disponible"

### CA-09 — Reserva en el pasado

**Dado que** la hora de inicio ya pasó

**Cuando** intenta reservar

**Entonces** se rechaza con "No se puede reservar en el pasado"

### CA-10 — Reservas simultáneas

**Dado que** dos clientes confirman a la vez el mismo bloque

**Cuando** ambas se procesan

**Entonces** solo una queda confirmada y la otra se rechaza

## Caso exitoso

Entrada (la cancha está libre y el cliente cumple las reglas; reserva 16:00 por 2 horas) → Validación de las reglas RN-05, RN-06, RN-07, RN-08, RN-09, RN-10, RN-12 → Procesamiento → Resultado: se crea una reserva confirmada con monto = precio por hora x 2.

## Casos de error

| Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|
| Solape de horario | Rechazar | "Horario no disponible" | Reservas |
| Fuera de horario | Rechazar | Mensaje de horario | Reservas |
| Límite de 3 alcanzado | Rechazar | Mensaje de límite | Reservas del cliente |
| Cancha no activa o fecha pasada | Rechazar | Mensaje | Reservas |

## Integridad / no modificación

Si la reserva no puede realizarse: no se registra la reserva, no se marca ningún bloque como ocupado y no cambia el conteo de reservas del cliente.

## Criterios INVEST

- **Independiente:** solo requiere HU-02, HU-06, HU-08.
- **Negociable:** el detalle de la interfaz puede discutirse; las reglas son las del PRD.
- **Valiosa:** asegurar mi horario de juego.
- **Estimable:** 8 puntos.
- **Pequeña:** sí (≤ 8 puntos).
- **Testeable:** 10 escenarios BDD (5 con esquema y ejemplos).

## Escenarios BDD

- `features/reservas.feature` — Reservar una cancha libre y calcular el monto
- `features/reservas.feature` — Rechazar una reserva que se solapa con otra confirmada
- `features/reservas.feature` — Permitir una reserva contigua a otra existente
- `features/reservas.feature` — Rechazar reservas fuera del horario de la cancha
- `features/reservas.feature` — Rechazar una duración distinta de 1 o 2 horas
- `features/reservas.feature` — Rechazar una hora de inicio que no es exacta
- `features/reservas.feature` — Rechazar la cuarta reserva futura de un cliente
- `features/reservas.feature` — Rechazar una reserva en una cancha en mantenimiento
- `features/reservas.feature` — Rechazar una reserva en una fecha y hora que ya pasó
- `features/reservas.feature` — Dos clientes reservan a la vez el mismo horario



---

# HU-10 — Consultar Mis Reservas

| Campo | Valor |
|---|---|
| ID | HU-10 |
| Título | Consultar Mis Reservas |
| Módulo | Reservas |
| Actor principal | Cliente |
| Requisitos que cubre | RF-09 |
| Prioridad (MoSCoW) | Should |
| Estimación | 2 puntos de historia — Listado filtrado por usuario. |
| Dependencias | HU-02, HU-09 |
| Estado | Pendiente |
| Origen | HU-007 (etapa 1, ajustada) |

## Historia

> **Como** cliente,
> **quiero** ver mis reservas con su estado y monto,
> **para** recordar mis horarios y decidir si cancelo alguna.

## Análisis previo

- **Dato:** cubre RF-09 y las reglas RN-14 del PRD.
- **Inferencia:** Ninguna.
- **Pendiente de definición:** Ninguno.

## Dependencias

- HU-02 Iniciar Sesión
- HU-09 Reservar Cancha

## Precondiciones

- El cliente tiene la sesión iniciada.

## Reglas de negocio

### RN-14 — Reservas propias
Un cliente solo ve y cancela sus propias reservas.

## Descripción funcional

El cliente abre "Mis reservas" y ve cancha, fecha, horario, monto y estado de sus reservas, incluidas las canceladas. Nunca ve las de otros clientes.

## Criterios de aceptación

### CA-01 — Solo las propias

**Dado que** el cliente tiene reservas y otros también

**Cuando** abre "Mis reservas"

**Entonces** ve únicamente las suyas

### CA-02 — Sin reservas

**Dado que** el cliente no tiene reservas

**Cuando** abre "Mis reservas"

**Entonces** ve "Aún no tienes reservas"

### CA-03 — Canceladas visibles

**Dado que** el cliente canceló una reserva

**Cuando** abre "Mis reservas"

**Entonces** la ve con estado cancelada

## Caso exitoso

Entrada (el cliente tiene reservas y otros también; abre "Mis reservas") → Validación de las reglas RN-14 → Procesamiento → Resultado: ve únicamente las suyas.

## Casos de error

| Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|
| Sin sesión | Redirigir al login | Pantalla de login | Reservas |
| Acceso a reserva ajena por URL | Denegar | Acceso denegado | Reservas |

## Integridad / no modificación

Operación de solo lectura.

## Criterios INVEST

- **Independiente:** solo requiere HU-02, HU-09.
- **Negociable:** el detalle de la interfaz puede discutirse; las reglas son las del PRD.
- **Valiosa:** recordar mis horarios y decidir si cancelo alguna.
- **Estimable:** 2 puntos.
- **Pequeña:** sí (≤ 8 puntos).
- **Testeable:** 3 escenarios BDD (0 con esquema y ejemplos).

## Escenarios BDD

- `features/reservas.feature` — Un cliente ve solamente sus reservas
- `features/reservas.feature` — Un cliente sin reservas ve un mensaje
- `features/reservas.feature` — Las reservas canceladas se muestran con su estado



---

# HU-11 — Cancelar Reserva

| Campo | Valor |
|---|---|
| ID | HU-11 |
| Título | Cancelar Reserva |
| Módulo | Reservas |
| Actor principal | Cliente |
| Requisitos que cubre | RF-10 |
| Prioridad (MoSCoW) | Must |
| Estimación | 3 puntos de historia — Validación de plazo y liberación del horario. |
| Dependencias | HU-09, HU-10 |
| Estado | Pendiente |
| Origen | HU-008 (etapa 1, ajustada) |

## Historia

> **Como** cliente,
> **quiero** cancelar una reserva que no usaré,
> **para** liberar el horario y recuperar un cupo de mi límite de reservas.

## Análisis previo

- **Dato:** cubre RF-10 y las reglas RN-10, RN-11, RN-14 del PRD.
- **Inferencia:** La cancelación no genera reembolso porque el sistema no maneja pagos.
- **Pendiente de definición:** Política de reembolso.

## Dependencias

- HU-09 Reservar Cancha
- HU-10 Consultar Mis Reservas

## Precondiciones

- El cliente tiene la sesión iniciada.
- La reserva es suya y está confirmada.

## Reglas de negocio

### RN-10 — Límite por cliente
Un cliente puede tener como máximo 3 reservas confirmadas futuras.

### RN-11 — Plazo de cancelación
El cliente cancela hasta 2 horas antes del inicio (inclusive); el administrador, hasta el inicio de la reserva.

### RN-14 — Reservas propias
Un cliente solo ve y cancela sus propias reservas.

### RN-18 — Auditoría y motivo obligatorio
Toda cancelación registra quién canceló y el motivo. El motivo es obligatorio para clientes y administradores.

## Descripción funcional

El cliente elige "Cancelar" en una reserva confirmada e indica el motivo. El sistema valida que sea suya, que el motivo esté presente y que falten 2 horas o más para el inicio; entonces cambia su estado a cancelada, registra quién canceló y el motivo, y libera el horario.

## Criterios de aceptación

### CA-01 — Con anticipación suficiente

**Dado que** faltan más de 2 horas para el inicio

**Cuando** cancela

**Entonces** la reserva queda cancelada y el horario libre

### CA-02 — Límite del plazo

**Dado que** faltan exactamente 2 horas

**Cuando** cancela

**Entonces** la cancelación se acepta

### CA-03 — Fuera de plazo

**Dado que** faltan menos de 2 horas

**Cuando** intenta cancelar

**Entonces** se rechaza con "No se puede cancelar con menos de 2 horas de anticipación"

### CA-04 — Reserva ajena

**Dado que** la reserva es de otro cliente

**Cuando** intenta cancelarla

**Entonces** se le niega el acceso y la reserva sigue confirmada

### CA-05 — Ya cancelada

**Dado que** la reserva ya está cancelada

**Cuando** intenta cancelarla otra vez

**Entonces** ve "La reserva ya está cancelada"

### CA-06 — Libera cupo

**Dado que** el cliente tenía 3 reservas futuras

**Cuando** cancela una y reserva otra

**Entonces** la nueva reserva se acepta

### CA-07 — Motivo obligatorio

**Dado que** el cliente intenta cancelar una reserva

**Cuando** no indica el motivo

**Entonces** se rechaza la cancelación

**Y** la reserva sigue confirmada

## Caso exitoso

Entrada (faltan más de 2 horas para el inicio; indica un motivo y cancela) → Validación de las reglas RN-10, RN-11, RN-14, RN-18 → Procesamiento → Resultado: la reserva queda cancelada con su motivo, se registra quién la canceló y el horario queda libre.

## Casos de error

| Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|
| Plazo vencido | Rechazar | Mensaje de plazo | Estado de la reserva |
| Reserva ajena | Denegar | 403/404 | Reserva |
| Ya cancelada | Informar | Mensaje | Reserva |
| Motivo vacío | Rechazar | Motivo obligatorio | Reserva |

## Integridad / no modificación

Si la cancelación falla, la reserva sigue confirmada y el horario ocupado.

## Criterios INVEST

- **Independiente:** solo requiere HU-09, HU-10.
- **Negociable:** el detalle de la interfaz puede discutirse; las reglas son las del PRD.
- **Valiosa:** liberar el horario y recuperar un cupo de mi límite de reservas.
- **Estimable:** 3 puntos.
- **Pequeña:** sí (≤ 8 puntos).
- **Testeable:** 4 escenarios BDD (1 con esquema y ejemplos).

## Escenarios BDD

- `features/reservas.feature` — Cancelar una reserva según la anticipación
- `features/reservas.feature` — Un cliente no puede cancelar la reserva de otro
- `features/reservas.feature` — No se puede cancelar una reserva ya cancelada
- `features/reservas.feature` — Cancelar una reserva libera un cupo del límite de 3



---

# HU-12 — Consultar Reservas del Día

| Campo | Valor |
|---|---|
| ID | HU-12 |
| Título | Consultar Reservas del Día |
| Módulo | Reservas |
| Actor principal | Administrador |
| Requisitos que cubre | RF-11 |
| Prioridad (MoSCoW) | Should |
| Estimación | 3 puntos de historia — Listado con filtros por fecha y cancha. |
| Dependencias | HU-02, HU-09 |
| Estado | Pendiente |
| Origen | HU-009 (etapa 1, ajustada) |

## Historia

> **Como** administrador,
> **quiero** ver las reservas de una fecha y filtrarlas por cancha,
> **para** preparar la atención del día y detectar horarios libres.

## Análisis previo

- **Dato:** cubre RF-11 y las reglas RN-17 del PRD.
- **Inferencia:** Ninguna.
- **Pendiente de definición:** Ninguno.

## Dependencias

- HU-02 Iniciar Sesión
- HU-09 Reservar Cancha

## Precondiciones

- El administrador tiene la sesión iniciada.

## Reglas de negocio

### RN-17 — Funciones del administrador
Solo el administrador gestiona canchas y horarios y ve las reservas de todos los clientes.

## Descripción funcional

El administrador elige una fecha (por defecto hoy) y, opcionalmente, una cancha. El sistema lista las reservas ordenadas por hora con cliente, cancha, horario, monto y estado.

## Criterios de aceptación

### CA-01 — Listado ordenado

**Dado que** hay reservas ese día

**Cuando** el administrador consulta la fecha

**Entonces** ve las reservas ordenadas por hora con sus datos

### CA-02 — Filtro por cancha

**Dado que** hay reservas en varias canchas

**Cuando** filtra por una cancha

**Entonces** ve solo las de esa cancha

### CA-03 — Sin reservas

**Dado que** no hay reservas ese día

**Cuando** consulta

**Entonces** ve "No hay reservas para esta fecha"

### CA-04 — Acceso restringido

**Dado que** un cliente tiene la sesión iniciada

**Cuando** intenta abrir la pantalla

**Entonces** se le niega el acceso

## Caso exitoso

Entrada (hay reservas ese día; el administrador consulta la fecha) → Validación de las reglas RN-17 → Procesamiento → Resultado: ve las reservas ordenadas por hora con sus datos.

## Casos de error

| Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|
| Rol sin permiso | Denegar | Acceso denegado | Reservas |
| Fecha inválida | Rechazar | Mensaje | Reservas |

## Integridad / no modificación

Operación de solo lectura.

## Criterios INVEST

- **Independiente:** solo requiere HU-02, HU-09.
- **Negociable:** el detalle de la interfaz puede discutirse; las reglas son las del PRD.
- **Valiosa:** preparar la atención del día y detectar horarios libres.
- **Estimable:** 3 puntos.
- **Pequeña:** sí (≤ 8 puntos).
- **Testeable:** 4 escenarios BDD (0 con esquema y ejemplos).

## Escenarios BDD

- `features/reservas.feature` — El administrador ve las reservas del día ordenadas por hora
- `features/reservas.feature` — Filtrar las reservas del día por cancha
- `features/reservas.feature` — Un día sin reservas muestra un mensaje
- `features/reservas.feature` — Un cliente no puede ver las reservas de todos



---

# HU-13 — Consultar Ocupación de Canchas

| Campo | Valor |
|---|---|
| ID | HU-13 |
| Título | Consultar Ocupación de Canchas |
| Módulo | Reportes |
| Actor principal | Administrador |
| Requisitos que cubre | RF-12 |
| Prioridad (MoSCoW) | Could |
| Estimación | 5 puntos de historia — Agregaciones por cancha y por deporte sobre horarios y reservas. |
| Dependencias | HU-06, HU-09 |
| Estado | Pendiente |
| Origen | Nueva en la etapa 2 |

## Historia

> **Como** administrador,
> **quiero** ver el porcentaje de ocupación por cancha y por deporte en un rango de fechas,
> **para** decidir horarios, precios y mantenimiento con datos.

## Análisis previo

- **Dato:** cubre RF-12 y las reglas RN-05, RN-07 del PRD.
- **Inferencia:** Se cuentan solo horas dentro del horario de atención.
- **Pendiente de definición:** Exportar el reporte.

## Dependencias

- HU-06 Definir Horarios de una Cancha
- HU-09 Reservar Cancha

## Precondiciones

- El administrador tiene la sesión iniciada.

## Reglas de negocio

### RN-05 — Horario por cancha y día
Cada cancha tiene un horario de atención por día de la semana; solo se reserva dentro de él. Un día sin horario significa cancha cerrada.

### RN-07 — Sin solapes
No pueden existir dos reservas confirmadas que se solapen en la misma cancha y fecha. Las canceladas liberan el horario.

## Descripción funcional

El administrador elige una cancha o un deporte y un rango de fechas. El sistema calcula las horas disponibles según los horarios, las horas reservadas (solo reservas confirmadas) y el porcentaje de ocupación.

## Criterios de aceptación

### CA-01 — Ocupación de una cancha

**Dado que** hay reservas confirmadas en el rango

**Cuando** consulta Fútbol 1 del 03 al 05 de diciembre

**Entonces** ve 33 horas disponibles, 5 reservadas y 15,2 % de ocupación

### CA-02 — Ocupación de un deporte

**Dado que** hay reservas de varias canchas

**Cuando** consulta Tenis del 04 al 06 de diciembre

**Entonces** ve 72 horas disponibles, 4 reservadas y 5,6 % de ocupación

### CA-03 — Reservas canceladas

**Dado que** la única reserva del día está cancelada

**Cuando** consulta esa cancha ese día

**Entonces** ve 0 horas reservadas y 0,0 % de ocupación

### CA-04 — Rango inválido

**Dado que** la fecha final es anterior a la inicial

**Cuando** consulta

**Entonces** se rechaza con un mensaje claro

## Caso exitoso

Entrada (hay reservas confirmadas en el rango; consulta Fútbol 1 del 03 al 05 de diciembre) → Validación de las reglas RN-05, RN-07 → Procesamiento → Resultado: ve 33 horas disponibles, 5 reservadas y 15,2 % de ocupación.

## Casos de error

| Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|
| Rango inválido | Rechazar | Mensaje | Datos |
| Rol sin permiso | Denegar | Acceso denegado | Datos |

## Integridad / no modificación

Operación de solo lectura.

## Criterios INVEST

- **Independiente:** solo requiere HU-06, HU-09.
- **Negociable:** el detalle de la interfaz puede discutirse; las reglas son las del PRD.
- **Valiosa:** decidir horarios, precios y mantenimiento con datos.
- **Estimable:** 5 puntos.
- **Pequeña:** sí (≤ 8 puntos).
- **Testeable:** 4 escenarios BDD (0 con esquema y ejemplos).

## Escenarios BDD

- `features/reportes.feature` — Ocupación de una cancha en un rango de fechas
- `features/reportes.feature` — Ocupación de un deporte completo en un rango de fechas
- `features/reportes.feature` — Las reservas canceladas no cuentan como ocupación
- `features/reportes.feature` — Rechazar un rango de fechas inválido



---

# HU-14 — Ver Detalle de una Cancha

| Campo | Valor |
|---|---|
| ID | HU-14 |
| Título | Ver Detalle de una Cancha |
| Módulo | Consulta de canchas |
| Actor principal | Cliente |
| Requisitos que cubre | RF-06 |
| Prioridad (MoSCoW) | Should |
| Estimación | 2 puntos de historia — Muestra datos de la cancha y sus horarios por día. |
| Dependencias | HU-04, HU-06 |
| Estado | Pendiente |
| Origen | Nueva en la etapa 2 |

## Historia

> **Como** cliente,
> **quiero** ver el detalle de una cancha con su deporte, superficie, precio y horarios por día,
> **para** saber cuándo atiende antes de elegir una fecha.

## Análisis previo

- **Dato:** cubre RF-06 y las reglas RN-05 del PRD.
- **Inferencia:** Ninguna.
- **Pendiente de definición:** Ninguno.

## Dependencias

- HU-04 Registrar Cancha
- HU-06 Definir Horarios de una Cancha

## Precondiciones

- El cliente tiene la sesión iniciada.

## Reglas de negocio

### RN-05 — Horario por cancha y día
Cada cancha tiene un horario de atención por día de la semana; solo se reserva dentro de él. Un día sin horario significa cancha cerrada.

## Descripción funcional

El cliente abre una cancha y ve deporte, superficie, capacidad, precio por hora y el horario de cada día de la semana, indicando "Cerrado" los días sin horario.

## Criterios de aceptación

### CA-01 — Detalle completo

**Dado que** la cancha tiene horarios definidos

**Cuando** el cliente abre su detalle

**Entonces** ve deporte, superficie, precio y horarios por día

### CA-02 — Día cerrado

**Dado que** la cancha no atiende un día

**Cuando** abre su detalle

**Entonces** ve "Cerrado" ese día

## Caso exitoso

Entrada (la cancha tiene horarios definidos; el cliente abre su detalle) → Validación de las reglas RN-05 → Procesamiento → Resultado: ve deporte, superficie, precio y horarios por día.

## Casos de error

| Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|
| Cancha inexistente | Informar | Mensaje 404 | Canchas |

## Integridad / no modificación

Operación de solo lectura.

## Criterios INVEST

- **Independiente:** solo requiere HU-04, HU-06.
- **Negociable:** el detalle de la interfaz puede discutirse; las reglas son las del PRD.
- **Valiosa:** saber cuándo atiende antes de elegir una fecha.
- **Estimable:** 2 puntos.
- **Pequeña:** sí (≤ 8 puntos).
- **Testeable:** 2 escenarios BDD (1 con esquema y ejemplos).

## Escenarios BDD

- `features/canchas.feature` — Ver el detalle de una cancha con sus horarios
- `features/canchas.feature` — Horario de cada cancha según el día



---

# HU-15 — Cancelar una Reserva como Administrador

| Campo | Valor |
|---|---|
| ID | HU-15 |
| Título | Cancelar una Reserva como Administrador |
| Módulo | Reservas |
| Actor principal | Administrador |
| Requisitos que cubre | RF-10 |
| Prioridad (MoSCoW) | Could |
| Estimación | 3 puntos de historia — Reutiliza la cancelación con distinto plazo y registro de quién cancela. |
| Dependencias | HU-09, HU-12 |
| Estado | Pendiente |
| Origen | Nueva en la etapa 2 |

## Historia

> **Como** administrador,
> **quiero** cancelar la reserva de un cliente,
> **para** liberar el horario cuando la cancha no puede usarse.

## Análisis previo

- **Dato:** cubre RF-10 y las reglas RN-11, RN-17, RN-18 del PRD.
- **Inferencia:** Se avisa al cliente fuera del sistema.
- **Pendiente de definición:** Notificación automática al cliente.

## Dependencias

- HU-09 Reservar Cancha
- HU-12 Consultar Reservas del Día

## Precondiciones

- El administrador tiene la sesión iniciada.
- La reserva está confirmada y aún no ha comenzado.

## Reglas de negocio

### RN-11 — Plazo de cancelación
El cliente cancela hasta 2 horas antes del inicio (inclusive); el administrador, hasta el inicio de la reserva.

### RN-17 — Funciones del administrador
Solo el administrador gestiona canchas y horarios y ve las reservas de todos los clientes.

### RN-18 — Auditoría
Se registra qué administrador crea o modifica canchas y horarios (created_by, updated_by) y quién cancela una reserva, con su motivo opcional (cancelada_por, motivo_cancelacion).

## Descripción funcional

El administrador cancela una reserva confirmada que todavía no empezó, sin el plazo de 2 horas. El sistema la marca cancelada, registra al administrador como quien canceló y libera el horario.

## Criterios de aceptación

### CA-01 — Cancelación exitosa

**Dado que** la reserva está confirmada y no ha comenzado

**Cuando** el administrador la cancela indicando un motivo

**Entonces** queda cancelada con su motivo, se registra al administrador como quien canceló y el horario queda libre

### CA-02 — Reserva iniciada

**Dado que** la reserva ya comenzó

**Cuando** el administrador intenta cancelarla

**Entonces** se rechaza con "No se puede cancelar una reserva que ya comenzó"

## Caso exitoso

Entrada (la reserva está confirmada y no ha comenzado; el administrador la cancela indicando un motivo) → Validación de las reglas RN-11, RN-17, RN-18 → Procesamiento → Resultado: queda cancelada con su motivo, se registra al administrador como quien canceló y el horario queda libre.

## Casos de error

| Condición | Acción | Resultado | Datos que NO deben modificarse |
|---|---|---|---|
| Reserva ya iniciada | Rechazar | Mensaje | Estado de la reserva |
| Rol sin permiso | Denegar | Acceso denegado | Reserva |

## Integridad / no modificación

Si se rechaza, la reserva sigue confirmada.

## Criterios INVEST

- **Independiente:** solo requiere HU-09, HU-12.
- **Negociable:** el detalle de la interfaz puede discutirse; las reglas son las del PRD.
- **Valiosa:** liberar el horario cuando la cancha no puede usarse.
- **Estimable:** 3 puntos.
- **Pequeña:** sí (≤ 8 puntos).
- **Testeable:** 2 escenarios BDD (0 con esquema y ejemplos).

## Escenarios BDD

- `features/reservas.feature` — El administrador cancela una reserva próxima y queda registrado
- `features/reservas.feature` — El administrador no puede cancelar una reserva que ya comenzó

