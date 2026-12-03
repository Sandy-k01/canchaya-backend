# language: es
@canchas
Característica: Gestión de canchas, deportes y horarios
  Como administrador del complejo y como cliente
  quiero que las canchas, sus deportes y sus horarios estén definidos con precisión
  para saber qué canchas existen, de qué deporte son y cuándo se pueden reservar

  Antecedentes:
    Dado que el complejo tiene las siguientes canchas activas:
      | cancha    | deporte | superficie       | precio_hora |
      | Fútbol 1  | Fútbol  | Césped sintético | 120         |
      | Fútbol 2  | Fútbol  | Césped sintético | 120         |
      | Básquet 1 | Básquet | Cemento pulido   | 90          |
      | Básquet 2 | Básquet | Cemento pulido   | 90          |
      | Tenis 1   | Tenis   | Arcilla          | 70          |
      | Tenis 2   | Tenis   | Arcilla          | 70          |

  # ---------------- HU-04 Registrar cancha ----------------
  @HU-04 @RF-03 @RN-04 @RN-18 @camino-feliz
  Escenario: Registrar una cancha nueva de un deporte existente
    Dado que el administrador tiene la sesión iniciada
    Cuando registra la cancha "Tenis 3" del deporte "Tenis" con superficie "Arcilla", capacidad 4 y precio por hora 70
    Entonces la cancha queda registrada con estado "activa"
    Y aparece en el listado de canchas del deporte "Tenis"
    Y se registra al administrador como quien creó la cancha

  @HU-04 @RF-03 @RN-04 @caso-error
  Escenario: Rechazar una cancha con nombre repetido
    Dado que el administrador tiene la sesión iniciada
    Cuando intenta registrar otra cancha con el nombre "Fútbol 1"
    Entonces se rechaza el registro con el mensaje "Ya existe una cancha con ese nombre"
    Y el complejo sigue teniendo 6 canchas

  @HU-04 @RF-03 @RN-04 @caso-error
  Esquema del escenario: Rechazar un precio por hora inválido
    Dado que el administrador tiene la sesión iniciada
    Cuando registra la cancha "Tenis 3" del deporte "Tenis" con precio por hora "<precio>"
    Entonces se rechaza el registro con el mensaje "<mensaje>"

    Ejemplos:
      | precio | mensaje                              |
      | 0      | El precio debe ser mayor que 0       |
      | -50    | El precio debe ser mayor que 0       |
      | abc    | El precio debe ser un número         |

  @HU-04 @RF-03 @RN-04 @caso-error
  Escenario: Rechazar una cancha de un deporte inexistente
    Dado que el administrador tiene la sesión iniciada
    Cuando registra la cancha "Rugby 1" del deporte "Rugby"
    Entonces se rechaza el registro con el mensaje "El deporte seleccionado no existe"

  @HU-04 @RF-03 @RN-17 @caso-error
  Escenario: Un cliente no puede registrar canchas
    Dado que "ana.quispe@correo.com" tiene la sesión iniciada como cliente
    Cuando intenta abrir el formulario de registro de canchas
    Entonces se le niega el acceso

  # ---------------- HU-05 Actualizar cancha ----------------
  @HU-05 @RF-04 @RN-12 @RN-18 @camino-feliz
  Escenario: Cambiar el precio no altera el monto de las reservas existentes
    Dado que "Ana Quispe" tiene una reserva confirmada de 2 horas en "Fútbol 1" con monto 240
    Cuando el administrador cambia el precio por hora de "Fútbol 1" a 140
    Entonces las nuevas reservas de "Fútbol 1" calculan 140 por hora
    Y la reserva existente de "Ana Quispe" conserva el monto 240
    Y se registra al administrador como quien modificó la cancha

  @HU-05 @RF-04 @RN-13 @camino-feliz
  Escenario: Pasar a mantenimiento una cancha sin reservas futuras
    Dado que "Tenis 2" no tiene reservas confirmadas futuras
    Cuando el administrador cambia su estado a "mantenimiento"
    Entonces "Tenis 2" queda en mantenimiento
    Y deja de aparecer entre las canchas reservables

  @HU-05 @RF-04 @RN-13 @caso-error
  Escenario: Rechazar el mantenimiento de una cancha con reservas futuras
    Dado que "Fútbol 1" tiene una reserva confirmada futura
    Cuando el administrador intenta cambiar su estado a "mantenimiento"
    Entonces se rechaza el cambio con el mensaje "La cancha tiene reservas futuras confirmadas"
    Y "Fútbol 1" sigue activa

  @HU-05 @RF-04 @RN-04 @caso-error
  Escenario: Rechazar renombrar una cancha con el nombre de otra
    Cuando el administrador intenta renombrar "Fútbol 2" como "Fútbol 1"
    Entonces se rechaza el cambio con el mensaje "Ya existe una cancha con ese nombre"
    Y "Fútbol 2" conserva su nombre

  # ---------------- HU-06 Definir horarios de una cancha ----------------
  @HU-06 @RF-05 @RN-05 @RN-18 @camino-feliz
  Esquema del escenario: Definir el horario de atención de una cancha por día
    Cuando el administrador define para "Tenis 1" el día "<día>" de <apertura> a <cierre>
    Entonces el horario de "Tenis 1" los "<día>" queda de <apertura> a <cierre>
    Y se registra al administrador como quien definió el horario

    Ejemplos:
      | día     | apertura | cierre |
      | lunes   | 07:00    | 19:00  |
      | sábado  | 09:00    | 21:00  |

  @HU-06 @RF-05 @RN-05 @caso-error
  Esquema del escenario: Rechazar un horario donde el cierre no es posterior a la apertura
    Cuando el administrador define para "Tenis 1" el día "lunes" de <apertura> a <cierre>
    Entonces se rechaza el horario con el mensaje "La hora de cierre debe ser posterior a la de apertura"

    Ejemplos:
      | apertura | cierre |
      | 19:00    | 07:00  |
      | 10:00    | 10:00  |

  @HU-06 @RF-05 @RN-05 @caso-error
  Escenario: Rechazar horas que no son exactas
    Cuando el administrador define para "Tenis 1" el día "lunes" de 07:30 a 19:00
    Entonces se rechaza el horario con el mensaje "Las horas deben ser exactas"

  @HU-06 @RF-05 @RN-05 @camino-feliz
  Escenario: Cerrar una cancha un día de la semana
    Dado que "Básquet 1" no tiene reservas confirmadas futuras los lunes
    Cuando el administrador elimina el horario de los lunes de "Básquet 1"
    Entonces "Básquet 1" figura como cerrada los lunes

  @HU-06 @RF-05 @RN-15 @caso-error
  Escenario: Rechazar un horario que deja reservas confirmadas fuera
    Dado que "Fútbol 1" tiene una reserva confirmada el jueves 2026-12-03 de 18:00 a 20:00
    Cuando el administrador cambia el horario de los jueves de "Fútbol 1" a 08:00 - 17:00
    Entonces se rechaza el cambio con el mensaje "Hay reservas confirmadas fuera del nuevo horario"
    Y el horario de los jueves de "Fútbol 1" sigue de 14:00 a 23:00

  # ---------------- HU-07 Consultar canchas por deporte ----------------
  @HU-07 @RF-06 @RN-04 @camino-feliz
  Escenario: Ver las canchas de un deporte
    Cuando el cliente consulta las canchas del deporte "Básquet"
    Entonces ve "Básquet 1" y "Básquet 2" con su superficie y su precio por hora

  @HU-07 @RF-06 @RN-04 @camino-feliz
  Esquema del escenario: Cada deporte del complejo tiene dos canchas
    Cuando el cliente consulta las canchas del deporte "<deporte>"
    Entonces ve <cantidad> canchas

    Ejemplos:
      | deporte | cantidad |
      | Fútbol  | 2        |
      | Básquet | 2        |
      | Tenis   | 2        |

  @HU-07 @RF-06 @RN-08 @caso-alternativo
  Escenario: Las canchas en mantenimiento no se ofrecen al cliente
    Dado que "Tenis 2" está en mantenimiento
    Cuando el cliente consulta las canchas del deporte "Tenis"
    Entonces ve solamente "Tenis 1"

  @HU-07 @RF-06 @caso-error
  Escenario: Deporte sin canchas disponibles
    Dado que "Tenis 1" y "Tenis 2" están en mantenimiento
    Cuando el cliente consulta las canchas del deporte "Tenis"
    Entonces ve el mensaje "No hay canchas disponibles para este deporte"

  # ---------------- HU-14 Ver detalle de una cancha ----------------
  @HU-14 @RF-06 @RN-05 @camino-feliz
  Escenario: Ver el detalle de una cancha con sus horarios
    Cuando el cliente consulta el detalle de "Fútbol 1"
    Entonces ve el deporte "Fútbol", la superficie "Césped sintético" y el precio 120 por hora
    Y ve el horario de lunes a viernes de 14:00 a 23:00
    Y ve el horario de sábado y domingo de 08:00 a 23:00

  @HU-14 @RF-06 @RN-05 @camino-feliz
  Esquema del escenario: Horario de cada cancha según el día
    Cuando el cliente consulta el detalle de "<cancha>"
    Entonces el horario del día "<día>" es "<horario>"

    Ejemplos:
      | cancha    | día     | horario       |
      | Fútbol 1  | jueves  | 14:00 - 23:00 |
      | Fútbol 2  | sábado  | 08:00 - 23:00 |
      | Básquet 1 | domingo | 09:00 - 21:00 |
      | Básquet 2 | lunes   | Cerrado       |
      | Tenis 1   | miércoles | 07:00 - 19:00 |
      | Tenis 2   | domingo | 07:00 - 19:00 |
