# HU-009 — Consultar Reservas del Día

| Campo | Valor |
|---|---|
| ID | HU-009 |
| Título | Consultar Reservas del Día |
| Módulo | Reservas |
| Actor principal | Administrador |
| Prioridad | Pendiente de priorización |
| Estimación | 3 SP — listado con filtros por fecha y cancha |
| Dependencias | HU-002 Iniciar Sesión; HU-006 Reservar Cancha |
| Estado | Pendiente |

## Historia
> **Como** administrador,
> **quiero** ver las reservas de una fecha, por cancha,
> **para** preparar la atención del día y detectar horarios libres.

## Análisis previo
- **Dato:** FR-009.
- **Inferencia:** muestra cliente, teléfono, horario, monto y estado; fecha por defecto = hoy.
- **Pendiente:** exportación del reporte.

## Dependencias
- HU-002: acceso con rol administrador.
- HU-006: genera las reservas.

## Precondiciones
- Administrador con sesión.

## Reglas de negocio
### RN-01 — Acceso por rol
Solo el administrador ve reservas de todos los clientes.
### RN-02 — Estados visibles
Se muestran confirmadas y canceladas, diferenciadas.

## Descripción funcional
1. El administrador elige fecha (por defecto hoy) y, opcionalmente, cancha.
2. El sistema lista reservas ordenadas por hora, con total de ocupación del día.
3. Sin resultados: mensaje vacío. Solo lectura.

## Criterios de aceptación
### CA-01 — Listado del día
**Dado que** hay reservas en la fecha
**Cuando** el administrador la consulta
**Entonces** ve cliente, cancha, horario, monto y estado ordenados por hora.

### CA-02 — Filtro por cancha
**Dado que** hay reservas en varias canchas
**Cuando** filtra por "Cancha 1"
**Entonces** solo ve las de esa cancha.

### CA-03 — Sin reservas
**Dado que** no hay reservas ese día
**Cuando** consulta
**Entonces** ve "sin reservas para esta fecha".

### CA-04 — Acceso restringido
**Dado que** un cliente tiene sesión
**Cuando** intenta abrir esta pantalla
**Entonces** se le deniega el acceso.

## Caso exitoso
Entrada: fecha de hoy, sin filtro → Validación de rol → Consulta de reservas del día → Lista ordenada por hora.

## Casos de error
| Condición | Acción | Resultado | No debe modificarse |
|---|---|---|---|
| Usuario sin rol admin | Denegar | Acceso denegado | Reservas |
| Fecha inválida | Rechazar | Mensaje | Reservas |

## Integridad
Operación de solo lectura.

## Gherkin
```gherkin
Feature: Consultar reservas del día

  Scenario: Filtrar por cancha
    Given reservas hoy en "Cancha 1" y "Cancha 2"
    When el administrador filtra por "Cancha 1"
    Then solo ve las reservas de "Cancha 1"
```
