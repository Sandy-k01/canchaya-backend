# Trazabilidad — CanchaYa

Conecta requisito → historia de usuario → entidades → escenarios BDD. La columna de escenarios se genera leyendo las etiquetas `@HU-xx` de los archivos `.feature`.

## Matriz principal

| Requisito | Historias | Entidades involucradas | Escenarios BDD |
|---|---|---|---|
| RF-01 Registrar cliente | HU-01 | roles, users | 4 escenarios (ver detalle abajo) |
| RF-02 Iniciar y cerrar sesión | HU-02, HU-03 | users | 6 escenarios (ver detalle abajo) |
| RF-03 Registrar cancha | HU-04 | canchas, deportes, users | 5 escenarios (ver detalle abajo) |
| RF-04 Actualizar cancha y su estado | HU-05 | canchas, reservas, users | 4 escenarios (ver detalle abajo) |
| RF-05 Definir horarios por cancha | HU-06 | canchas, horarios_cancha, users | 5 escenarios (ver detalle abajo) |
| RF-06 Consultar canchas por deporte y su detalle | HU-07, HU-14 | canchas, deportes, horarios_cancha | 6 escenarios (ver detalle abajo) |
| RF-07 Consultar disponibilidad | HU-08 | canchas, horarios_cancha, reservas | 5 escenarios (ver detalle abajo) |
| RF-08 Reservar cancha | HU-09 | canchas, horarios_cancha, reservas, users | 10 escenarios (ver detalle abajo) |
| RF-09 Consultar mis reservas | HU-10 | canchas, reservas | 3 escenarios (ver detalle abajo) |
| RF-10 Cancelar reserva | HU-11, HU-15 | reservas, users | 6 escenarios (ver detalle abajo) |
| RF-11 Consultar reservas del día | HU-12 | canchas, reservas, users | 4 escenarios (ver detalle abajo) |
| RF-12 Reporte de ocupación | HU-13 | canchas, deportes, horarios_cancha, reservas | 4 escenarios (ver detalle abajo) |

## Detalle por historia

| Historia | Requisito | Entidades | Escenario BDD (archivo: nombre) |
|---|---|---|---|
| HU-01 Registrar Cliente | RF-01 | users, roles | `autenticacion.feature`: "Registro exitoso de un cliente"<br>`autenticacion.feature`: "Rechazar el registro con un correo ya registrado"<br>`autenticacion.feature`: "Rechazar contraseñas inválidas en el registro"<br>`autenticacion.feature`: "Aceptar una contraseña de exactamente 8 caracteres" |
| HU-02 Iniciar Sesión | RF-02 | users | `autenticacion.feature`: "Inicio de sesión del administrador"<br>`autenticacion.feature`: "Inicio de sesión de un cliente"<br>`autenticacion.feature`: "Rechazar credenciales incorrectas sin revelar cuál dato falló"<br>`autenticacion.feature`: "Bloqueo temporal tras 5 intentos fallidos"<br>`autenticacion.feature`: "Un usuario inactivo no puede iniciar sesión" |
| HU-03 Cerrar Sesión | RF-02 | users | `autenticacion.feature`: "Cerrar sesión impide el acceso a páginas protegidas" |
| HU-04 Registrar Cancha | RF-03 | canchas, deportes, users | `canchas.feature`: "Registrar una cancha nueva de un deporte existente"<br>`canchas.feature`: "Rechazar una cancha con nombre repetido"<br>`canchas.feature`: "Rechazar un precio por hora inválido"<br>`canchas.feature`: "Rechazar una cancha de un deporte inexistente"<br>`canchas.feature`: "Un cliente no puede registrar canchas" |
| HU-05 Actualizar Cancha | RF-04 | canchas, reservas, users | `canchas.feature`: "Cambiar el precio no altera el monto de las reservas existentes"<br>`canchas.feature`: "Pasar a mantenimiento una cancha sin reservas futuras"<br>`canchas.feature`: "Rechazar el mantenimiento de una cancha con reservas futuras"<br>`canchas.feature`: "Rechazar renombrar una cancha con el nombre de otra" |
| HU-06 Definir Horarios de una Cancha | RF-05 | horarios_cancha, canchas, users | `canchas.feature`: "Definir el horario de atención de una cancha por día"<br>`canchas.feature`: "Rechazar un horario donde el cierre no es posterior a la apertura"<br>`canchas.feature`: "Rechazar horas que no son exactas"<br>`canchas.feature`: "Cerrar una cancha un día de la semana"<br>`canchas.feature`: "Rechazar un horario que deja reservas confirmadas fuera" |
| HU-07 Consultar Canchas por Deporte | RF-06 | canchas, deportes | `canchas.feature`: "Ver las canchas de un deporte"<br>`canchas.feature`: "Cada deporte del complejo tiene dos canchas"<br>`canchas.feature`: "Las canchas en mantenimiento no se ofrecen al cliente"<br>`canchas.feature`: "Deporte sin canchas disponibles" |
| HU-08 Consultar Disponibilidad | RF-07 | canchas, horarios_cancha, reservas | `reservas.feature`: "Ver los bloques libres y ocupados de una cancha"<br>`reservas.feature`: "Una reserva cancelada libera su horario"<br>`reservas.feature`: "Una cancha cerrada ese día no muestra bloques"<br>`reservas.feature`: "Rechazar la consulta de una fecha pasada"<br>`reservas.feature`: "Una cancha en mantenimiento no ofrece disponibilidad" |
| HU-09 Reservar Cancha | RF-08 | reservas, canchas, horarios_cancha, users | `reservas.feature`: "Reservar una cancha libre y calcular el monto"<br>`reservas.feature`: "Rechazar una reserva que se solapa con otra confirmada"<br>`reservas.feature`: "Permitir una reserva contigua a otra existente"<br>`reservas.feature`: "Rechazar reservas fuera del horario de la cancha"<br>`reservas.feature`: "Rechazar una duración distinta de 1 o 2 horas"<br>`reservas.feature`: "Rechazar una hora de inicio que no es exacta"<br>`reservas.feature`: "Rechazar la cuarta reserva futura de un cliente"<br>`reservas.feature`: "Rechazar una reserva en una cancha en mantenimiento"<br>`reservas.feature`: "Rechazar una reserva en una fecha y hora que ya pasó"<br>`reservas.feature`: "Dos clientes reservan a la vez el mismo horario" |
| HU-10 Consultar Mis Reservas | RF-09 | reservas, canchas | `reservas.feature`: "Un cliente ve solamente sus reservas"<br>`reservas.feature`: "Un cliente sin reservas ve un mensaje"<br>`reservas.feature`: "Las reservas canceladas se muestran con su estado" |
| HU-11 Cancelar Reserva | RF-10 | reservas | `reservas.feature`: "Cancelar una reserva según la anticipación"<br>`reservas.feature`: "Un cliente no puede cancelar la reserva de otro"<br>`reservas.feature`: "No se puede cancelar una reserva ya cancelada"<br>`reservas.feature`: "Cancelar una reserva libera un cupo del límite de 3" |
| HU-12 Consultar Reservas del Día | RF-11 | reservas, users, canchas | `reservas.feature`: "El administrador ve las reservas del día ordenadas por hora"<br>`reservas.feature`: "Filtrar las reservas del día por cancha"<br>`reservas.feature`: "Un día sin reservas muestra un mensaje"<br>`reservas.feature`: "Un cliente no puede ver las reservas de todos" |
| HU-13 Consultar Ocupación de Canchas | RF-12 | reservas, canchas, deportes, horarios_cancha | `reportes.feature`: "Ocupación de una cancha en un rango de fechas"<br>`reportes.feature`: "Ocupación de un deporte completo en un rango de fechas"<br>`reportes.feature`: "Las reservas canceladas no cuentan como ocupación"<br>`reportes.feature`: "Rechazar un rango de fechas inválido" |
| HU-14 Ver Detalle de una Cancha | RF-06 | canchas, deportes, horarios_cancha | `canchas.feature`: "Ver el detalle de una cancha con sus horarios"<br>`canchas.feature`: "Horario de cada cancha según el día" |
| HU-15 Cancelar una Reserva como Administrador | RF-10 | reservas, users | `reservas.feature`: "El administrador cancela una reserva próxima y queda registrado"<br>`reservas.feature`: "El administrador no puede cancelar una reserva que ya comenzó" |

## Evidencia de revisión

| Requisito | Historia | Escenario BDD | Pruebas | Commit/PR | Revisión seguridad | Revisión calidad | Estado |
|---|---|---|---|---|---|---|---|
| RF-10 Cancelar reserva | HU-11 | 7/7 escenarios aprobados (`[bdd-despues.txt](../evidencia/HU-11/bdd-despues.txt)`) | RECHAZADAS: cobertura del 70 % y las métricas obligatorias no fueron medidas (`[pruebas.md](../evidencia/HU-11/pruebas.md)`) | PENDIENTE | APROBADA: hallazgo de condición de carrera corregido mediante actualización condicional por reserva y estado confirmado (`[seguridad.md](../evidencia/HU-11/seguridad.md)`) | RECHAZADAS: cobertura, duplicación, mantenibilidad, p95 y accesibilidad sin medir (`[calidad.md](../evidencia/HU-11/calidad.md)`) | PENDIENTE |

## Reglas de negocio cubiertas

| Regla | Historias | Escenarios etiquetados |
|---|---|---|
| RN-01 Correo único | HU-01 | 2 |
| RN-02 Contraseña segura | HU-01 | 3 |
| RN-03 Bloqueo por intentos | HU-02 | 1 |
| RN-04 Datos de la cancha | HU-04, HU-05, HU-07 | 7 |
| RN-05 Horario por cancha y día | HU-06, HU-08, HU-09, HU-13, HU-14 | 11 |
| RN-06 Reserva por horas | HU-09 | 3 |
| RN-07 Sin solapes | HU-08, HU-09, HU-13 | 7 |
| RN-08 Cancha reservable | HU-07, HU-08, HU-09 | 3 |
| RN-09 Sin reservas en el pasado | HU-08, HU-09 | 2 |
| RN-10 Límite por cliente | HU-09, HU-11 | 2 |
| RN-11 Plazo de cancelación | HU-11, HU-15 | 2 |
| RN-12 Monto congelado | HU-05, HU-09 | 2 |
| RN-13 Canchas no se eliminan | HU-05 | 2 |
| RN-14 Reservas propias | HU-03, HU-10, HU-11 | 2 |
| RN-15 Consistencia de horarios | HU-06 | 1 |
| RN-16 Usuario inactivo | HU-02 | 1 |
| RN-17 Funciones del administrador | HU-04, HU-06, HU-12, HU-15 | 4 |
| RN-18 Auditoría | HU-04, HU-05, HU-06, HU-15 | 4 |

## Cobertura de entidades

| Entidad | Requisitos que la usan |
|---|---|
| `roles` | RF-01 |
| `deportes` | RF-03, RF-06, RF-12 |
| `users` | RF-01, RF-02, RF-03, RF-04, RF-05, RF-08, RF-10, RF-11 |
| `canchas` | RF-03, RF-04, RF-05, RF-06, RF-07, RF-08, RF-09, RF-11, RF-12 |
| `horarios_cancha` | RF-05, RF-06, RF-07, RF-08, RF-12 |
| `reservas` | RF-04, RF-07, RF-08, RF-09, RF-10, RF-11, RF-12 |

## Verificación de coherencia

- Requisitos sin historia: 0
- Historias sin escenario BDD: 0 (las 9 historias Must tienen al menos un escenario)
- Entidades sin requisito: 0
- Reglas de negocio sin escenario: 0
