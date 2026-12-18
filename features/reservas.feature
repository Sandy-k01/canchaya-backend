# language: es
@reservas
Característica: Disponibilidad, reserva y cancelación de canchas
  Como cliente y como administrador del complejo
  quiero consultar horarios libres, reservar, cancelar y supervisar las reservas
  para asegurar mi horario de juego y evitar choques de horario

  Antecedentes:
    Dado que la fecha y hora actual es "2026-12-02 10:00" (miércoles)
    Y que el complejo tiene las canchas "Fútbol 1", "Fútbol 2", "Básquet 1", "Básquet 2", "Tenis 1" y "Tenis 2" activas
    Y que los horarios de atención son:
      | cancha             | días                | horario       |
      | Fútbol 1 y 2       | lunes a viernes     | 14:00 - 23:00 |
      | Fútbol 1 y 2       | sábado y domingo    | 08:00 - 23:00 |
      | Básquet 1          | lunes a viernes     | 15:00 - 22:00 |
      | Básquet 2          | martes a viernes    | 15:00 - 22:00 |
      | Básquet 1 y 2      | sábado y domingo    | 09:00 - 21:00 |
      | Tenis 1 y 2        | todos los días      | 07:00 - 19:00 |

  # ---------------- HU-08 Consultar disponibilidad ----------------
  @HU-08 @RF-07 @RN-05 @RN-07 @camino-feliz
  Escenario: Ver los bloques libres y ocupados de una cancha
    Dado que "Fútbol 1" tiene reservas confirmadas el 2026-12-03 de 18:00 a 20:00 y de 20:00 a 21:00
    Cuando el cliente consulta la disponibilidad de "Fútbol 1" para el 2026-12-03
    Entonces ve bloques de una hora entre las 14:00 y las 23:00
    Y los bloques de las 18:00, 19:00 y 20:00 aparecen ocupados
    Y los demás bloques aparecen libres

  @HU-08 @RF-07 @RN-07 @caso-alternativo
  Escenario: Una reserva cancelada libera su horario
    Dado que "Fútbol 1" tiene una reserva cancelada el 2026-12-02 de 19:00 a 20:00
    Cuando el cliente consulta la disponibilidad de "Fútbol 1" para el 2026-12-02
    Entonces el bloque de las 19:00 aparece libre

  @HU-08 @RF-07 @RN-05 @caso-alternativo
  Escenario: Una cancha cerrada ese día no muestra bloques
    Cuando el cliente consulta la disponibilidad de "Básquet 2" para el 2026-12-07 (lunes)
    Entonces ve el mensaje "La cancha está cerrada ese día"
    Y no ve ningún bloque reservable

  @HU-08 @RF-07 @RN-09 @caso-error
  Escenario: Rechazar la consulta de una fecha pasada
    Cuando el cliente consulta la disponibilidad de "Tenis 1" para el 2026-12-01
    Entonces ve el mensaje "No se puede reservar en una fecha pasada"

  @HU-08 @RF-07 @RN-08 @caso-alternativo
  Escenario: Una cancha en mantenimiento no ofrece disponibilidad
    Dado que "Tenis 2" está en mantenimiento
    Cuando el cliente consulta la disponibilidad de "Tenis 2" para el 2026-12-10
    Entonces ve el mensaje "La cancha no está disponible"

  # ---------------- HU-09 Reservar cancha ----------------
  @HU-09 @RF-08 @RN-12 @camino-feliz
  Esquema del escenario: Reservar una cancha libre y calcular el monto
    Dado que "<cancha>" está libre el 2026-12-10 de 16:00 a <fin>
    Cuando "Luis Mamani" reserva "<cancha>" el 2026-12-10 a las 16:00 por <horas> hora(s)
    Entonces se crea una reserva confirmada de 16:00 a <fin>
    Y el monto de la reserva es <monto>

    Ejemplos:
      | cancha    | horas | fin   | monto |
      | Fútbol 1  | 1     | 17:00 | 120   |
      | Fútbol 1  | 2     | 18:00 | 240   |
      | Básquet 1 | 2     | 18:00 | 180   |
      | Tenis 1   | 1     | 17:00 | 70    |

  @HU-09 @RF-08 @RN-07 @caso-error
  Esquema del escenario: Rechazar una reserva que se solapa con otra confirmada
    Dado que "Fútbol 1" tiene una reserva confirmada el 2026-12-03 de 18:00 a 20:00
    Cuando "Luis Mamani" intenta reservar "Fútbol 1" el 2026-12-03 a las <inicio> por <horas> hora(s)
    Entonces se rechaza la reserva con el mensaje "Horario no disponible"
    Y no se crea ninguna reserva nueva

    Ejemplos:
      | inicio | horas |
      | 18:00  | 1     |
      | 19:00  | 2     |
      | 17:00  | 2     |

  @HU-09 @RF-08 @RN-07 @caso-limite
  Escenario: Permitir una reserva contigua a otra existente
    Dado que "Fútbol 1" tiene una reserva confirmada el 2026-12-03 de 18:00 a 20:00
    Cuando "Luis Mamani" reserva "Fútbol 1" el 2026-12-03 a las 20:00 por 1 hora
    Entonces se crea una reserva confirmada de 20:00 a 21:00

  @HU-09 @RF-08 @RN-05 @RN-06 @caso-error
  Esquema del escenario: Rechazar reservas fuera del horario de la cancha
    Cuando "Luis Mamani" intenta reservar "<cancha>" el <fecha> a las <inicio> por <horas> hora(s)
    Entonces se rechaza la reserva con el mensaje "<mensaje>"
    Y no se crea ninguna reserva nueva

    Ejemplos:
      | cancha    | fecha      | inicio | horas | mensaje                                       |
      | Básquet 2 | 2026-12-07 | 16:00  | 1     | La cancha está cerrada ese día                |
      | Tenis 1   | 2026-12-10 | 19:00  | 1     | La reserva está fuera del horario de la cancha |
      | Tenis 1   | 2026-12-10 | 18:00  | 2     | La reserva está fuera del horario de la cancha |
      | Fútbol 1  | 2026-12-10 | 13:00  | 1     | La reserva está fuera del horario de la cancha |
      | Fútbol 1  | 2026-12-10 | 22:00  | 2     | La reserva está fuera del horario de la cancha |

  @HU-09 @RF-08 @RN-06 @caso-error
  Esquema del escenario: Rechazar una duración distinta de 1 o 2 horas
    Cuando "Luis Mamani" intenta reservar "Fútbol 1" el 2026-12-10 a las 16:00 por <horas> hora(s)
    Entonces se rechaza la reserva con el mensaje "La duración debe ser de 1 o 2 horas"

    Ejemplos:
      | horas |
      | 3     |
      | 4     |

  @HU-09 @RF-08 @RN-06 @caso-error
  Escenario: Rechazar una hora de inicio que no es exacta
    Cuando "Luis Mamani" intenta reservar "Fútbol 1" el 2026-12-10 a las 16:30 por 1 hora
    Entonces se rechaza la reserva con el mensaje "La reserva debe iniciar en una hora exacta"

  @HU-09 @RF-08 @RN-10 @caso-limite
  Escenario: Rechazar la cuarta reserva futura de un cliente
    Dado que "Ana Quispe" tiene 3 reservas confirmadas futuras
    Cuando "Ana Quispe" intenta reservar "Tenis 2" el 2026-12-10 a las 10:00 por 1 hora
    Entonces se rechaza la reserva con el mensaje "Alcanzaste el máximo de 3 reservas futuras"
    Y "Ana Quispe" sigue teniendo 3 reservas confirmadas futuras

  @HU-09 @RF-08 @RN-08 @caso-error
  Escenario: Rechazar una reserva en una cancha en mantenimiento
    Dado que "Tenis 2" está en mantenimiento
    Cuando "Luis Mamani" intenta reservar "Tenis 2" el 2026-12-10 a las 10:00 por 1 hora
    Entonces se rechaza la reserva con el mensaje "La cancha no está disponible"

  @HU-09 @RF-08 @RN-09 @caso-error
  Esquema del escenario: Rechazar una reserva en una fecha y hora que ya pasó
    Cuando "Luis Mamani" intenta reservar "Tenis 1" el <fecha> a las <inicio> por 1 hora
    Entonces se rechaza la reserva con el mensaje "No se puede reservar en el pasado"

    Ejemplos:
      | fecha      | inicio |
      | 2026-12-02 | 08:00  |
      | 2026-12-01 | 10:00  |

  @HU-09 @RF-08 @RN-07 @concurrencia
  Escenario: Dos clientes reservan a la vez el mismo horario
    Dado que "Fútbol 2" está libre el 2026-12-10 de 18:00 a 19:00
    Cuando "Luis Mamani" y "Carla Flores" confirman al mismo tiempo la reserva de "Fútbol 2" el 2026-12-10 a las 18:00
    Entonces solo una de las dos reservas queda confirmada
    Y la otra se rechaza con el mensaje "Horario no disponible"

  # ---------------- HU-10 Consultar mis reservas ----------------
  @HU-10 @RF-09 @RN-14 @camino-feliz
  Escenario: Un cliente ve solamente sus reservas
    Dado que "Ana Quispe" tiene 3 reservas confirmadas y "Luis Mamani" tiene 2
    Cuando "Ana Quispe" abre "Mis reservas"
    Entonces ve 3 reservas con cancha, fecha, horario, monto y estado
    Y no ve ninguna reserva de "Luis Mamani"

  @HU-10 @RF-09 @caso-alternativo
  Escenario: Un cliente sin reservas ve un mensaje
    Dado que "Pedro Rojas" no tiene reservas
    Cuando "Pedro Rojas" abre "Mis reservas"
    Entonces ve el mensaje "Aún no tienes reservas"

  @HU-10 @RF-09 @caso-alternativo
  Escenario: Las reservas canceladas se muestran con su estado
    Dado que "Diego Choque" canceló una reserva
    Cuando "Diego Choque" abre "Mis reservas"
    Entonces ve esa reserva con el estado "cancelada"

  # ---------------- HU-11 Cancelar reserva ----------------
  @HU-11 @RF-10 @RN-11 @camino-feliz
  Esquema del escenario: Cancelar una reserva según la anticipación
    Dado que "Ana Quispe" tiene una reserva confirmada de "Tenis 1" hoy a las <inicio>
    Cuando "Ana Quispe" cancela esa reserva indicando el motivo "Cambio de planes"
    Entonces el resultado es "<resultado>"

    Ejemplos:
      | inicio | resultado                                                          |
      | 15:00  | reserva cancelada                                                  |
      | 12:00  | reserva cancelada                                                  |
      | 11:00  | rechazado: No se puede cancelar con menos de 2 horas de anticipación |

  @HU-11 @RF-10 @RN-14 @caso-error
  Escenario: Un cliente no puede cancelar la reserva de otro
    Dado que "Ana Quispe" tiene una reserva confirmada de "Tenis 1" mañana a las 10:00
    Cuando "Luis Mamani" intenta cancelar la reserva de "Ana Quispe" indicando el motivo "Cambio de planes"
    Entonces se le niega el acceso
    Y la reserva de "Ana Quispe" sigue confirmada

  @HU-11 @RF-10 @caso-error
  Escenario: No se puede cancelar una reserva ya cancelada
    Dado que "Diego Choque" tiene una reserva en estado "cancelada"
    Cuando "Diego Choque" intenta cancelarla otra vez indicando el motivo "Cambio de planes"
    Entonces ve el mensaje "La reserva ya está cancelada"

  @HU-11 @RF-10 @RN-18 @caso-error
  Escenario: El motivo de cancelación es obligatorio
    Dado que "Ana Quispe" tiene una reserva confirmada de "Tenis 1" hoy a las 15:00
    Cuando "Ana Quispe" intenta cancelarla sin indicar el motivo
    Entonces ve el mensaje "El motivo es obligatorio"

  @HU-11 @RF-10 @RN-10 @caso-alternativo
  Escenario: Cancelar una reserva libera un cupo del límite de 3
    Dado que "Ana Quispe" tiene 3 reservas confirmadas futuras
    Cuando "Ana Quispe" cancela una de ellas con más de 2 horas de anticipación indicando el motivo "Cambio de planes"
    Y reserva "Tenis 2" el 2026-12-10 a las 10:00 por 1 hora
    Entonces la nueva reserva queda confirmada

  # ---------------- HU-12 Consultar reservas del día ----------------
  @HU-12 @RF-11 @RN-17 @camino-feliz
  Escenario: El administrador ve las reservas del día ordenadas por hora
    Dado que el 2026-12-03 hay reservas confirmadas de "Fútbol 1" de 18:00 a 20:00, de "Fútbol 2" de 19:00 a 20:00 y de "Fútbol 1" de 20:00 a 21:00
    Cuando el administrador consulta las reservas del 2026-12-03
    Entonces ve 3 reservas ordenadas por hora: 18:00, 19:00 y 20:00
    Y cada reserva muestra cliente, cancha, horario, monto y estado

  @HU-12 @RF-11 @caso-alternativo
  Escenario: Filtrar las reservas del día por cancha
    Dado que el 2026-12-03 hay reservas en "Fútbol 1" y en "Fútbol 2"
    Cuando el administrador consulta las reservas del 2026-12-03 de la cancha "Fútbol 1"
    Entonces ve solamente las reservas de "Fútbol 1"

  @HU-12 @RF-11 @caso-alternativo
  Escenario: Un día sin reservas muestra un mensaje
    Cuando el administrador consulta las reservas del 2026-12-08
    Entonces ve el mensaje "No hay reservas para esta fecha"

  @HU-12 @RF-11 @RN-17 @caso-error
  Escenario: Un cliente no puede ver las reservas de todos
    Dado que "Ana Quispe" tiene la sesión iniciada como cliente
    Cuando intenta abrir la pantalla de reservas del día
    Entonces se le niega el acceso

  # ---------------- HU-15 Cancelar una reserva como administrador ----------------
  @HU-15 @RF-10 @RN-11 @RN-17 @RN-18 @camino-feliz
  Escenario: El administrador cancela una reserva próxima y queda registrado
    Dado que "Marcela Condori" tiene una reserva confirmada de "Tenis 1" hoy a las 11:00
    Cuando el administrador cancela esa reserva indicando el motivo "Mantenimiento urgente de la cancha"
    Entonces la reserva queda cancelada
    Y se registra al administrador como quien la canceló
    Y se guarda el motivo de la cancelación
    Y el horario queda libre

  @HU-15 @RF-10 @caso-error
  Escenario: El administrador no puede cancelar una reserva que ya comenzó
    Dado que existe una reserva confirmada de "Tenis 1" hoy a las 08:00
    Cuando el administrador intenta cancelarla
    Entonces se rechaza la cancelación con el mensaje "No se puede cancelar una reserva que ya comenzó"
