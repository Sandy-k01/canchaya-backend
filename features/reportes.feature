# language: es
@reportes
Característica: Reporte de ocupación de canchas
  Como administrador del complejo
  quiero ver qué porcentaje de las horas disponibles se reservó por cancha y por deporte
  para decidir horarios, precios y mantenimiento con datos

  Antecedentes:
    Dado que el administrador tiene la sesión iniciada
    Y que solo las reservas confirmadas cuentan como horas ocupadas
    Y que hay reservas registradas del 2026-12-03 al 2026-12-06

  @HU-13 @RF-12 @RN-05 @RN-07 @camino-feliz
  Escenario: Ocupación de una cancha en un rango de fechas
    Cuando consulta la ocupación de "Fútbol 1" del 2026-12-03 al 2026-12-05
    Entonces las horas disponibles son 33
    Y las horas reservadas son 5
    Y la ocupación es 15,2 %

  @HU-13 @RF-12 @RN-05 @camino-feliz
  Escenario: Ocupación de un deporte completo en un rango de fechas
    Cuando consulta la ocupación del deporte "Tenis" del 2026-12-04 al 2026-12-06
    Entonces las horas disponibles son 72
    Y las horas reservadas son 4
    Y la ocupación es 5,6 %

  @HU-13 @RF-12 @RN-07 @caso-limite
  Escenario: Las reservas canceladas no cuentan como ocupación
    Dado que "Fútbol 2" tiene una única reserva el 2026-12-04 y está cancelada
    Cuando consulta la ocupación de "Fútbol 2" del 2026-12-04 al 2026-12-04
    Entonces las horas disponibles son 9
    Y las horas reservadas son 0
    Y la ocupación es 0,0 %

  @HU-13 @RF-12 @caso-error
  Escenario: Rechazar un rango de fechas inválido
    Cuando consulta la ocupación de "Fútbol 1" del 2026-12-05 al 2026-12-03
    Entonces se rechaza la consulta con el mensaje "La fecha final debe ser posterior o igual a la inicial"
