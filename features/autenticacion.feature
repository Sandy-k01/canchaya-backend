# language: es
@autenticacion
Característica: Registro e inicio de sesión de usuarios
  Como visitante o usuario registrado de CanchaYa
  quiero registrarme, iniciar y cerrar sesión
  para acceder de forma segura a las funciones de mi rol

  Antecedentes:
    Dado que existen los roles "administrador" y "cliente"

  # ---------------- HU-01 Registrar cliente ----------------
  @HU-01 @RF-01 @RN-01 @RN-02 @camino-feliz
  Escenario: Registro exitoso de un cliente
    Dado que no existe un usuario con el correo "pedro.rojas@correo.com"
    Cuando una persona se registra con nombre "Pedro Rojas", correo "pedro.rojas@correo.com", teléfono "76543210" y contraseña "Clave2026!" confirmada
    Entonces se crea un usuario con rol "cliente" y estado "activo"
    Y la contraseña se almacena cifrada y no en texto plano

  @HU-01 @RF-01 @RN-01 @caso-error
  Escenario: Rechazar el registro con un correo ya registrado
    Dado que ya existe un usuario con el correo "ana.quispe@correo.com"
    Cuando una persona intenta registrarse con el correo "ana.quispe@correo.com"
    Entonces se rechaza el registro con el mensaje "El correo ya está registrado"
    Y no se crea ningún usuario nuevo

  @HU-01 @RF-01 @RN-02 @caso-error
  Esquema del escenario: Rechazar contraseñas inválidas en el registro
    Cuando una persona se registra con la contraseña "<contraseña>" y la confirmación "<confirmación>"
    Entonces se rechaza el registro con el mensaje "<mensaje>"
    Y no se crea ningún usuario nuevo

    Ejemplos:
      | contraseña | confirmación | mensaje                                         |
      | corta12    | corta12      | La contraseña debe tener al menos 8 caracteres  |
      | Clave2026! | Clave2027!   | La confirmación no coincide                     |
      |            |              | La contraseña es obligatoria                    |

  @HU-01 @RF-01 @RN-02 @caso-limite
  Escenario: Aceptar una contraseña de exactamente 8 caracteres
    Cuando una persona se registra con la contraseña "Clave123" y la confirmación "Clave123"
    Entonces el registro es aceptado

  # ---------------- HU-02 Iniciar sesión ----------------
  @HU-02 @RF-02 @camino-feliz
  Escenario: Inicio de sesión del administrador
    Dado que existe el administrador "admin@canchaya.com" con la contraseña "CAMBIAR_CLAVE_ADMIN"
    Cuando inicia sesión con esas credenciales
    Entonces accede al panel de administración

  @HU-02 @RF-02 @camino-feliz
  Escenario: Inicio de sesión de un cliente
    Dado que existe el cliente "ana.quispe@correo.com" con la contraseña "CAMBIAR_CLAVE_CLIENTE"
    Cuando inicia sesión con esas credenciales
    Entonces accede a la zona de clientes

  @HU-02 @RF-02 @caso-error
  Esquema del escenario: Rechazar credenciales incorrectas sin revelar cuál dato falló
    Cuando una persona inicia sesión con el correo "<correo>" y la contraseña "<contraseña>"
    Entonces se rechaza el acceso con el mensaje "Credenciales incorrectas"
    Y no se crea ninguna sesión

    Ejemplos:
      | correo                | contraseña  |
      | admin@canchaya.com    | incorrecta1 |
      | noexiste@correo.com   | CAMBIAR_CLAVE_ADMIN  |

  @HU-02 @RF-02 @RN-03 @caso-limite
  Escenario: Bloqueo temporal tras 5 intentos fallidos
    Dado que "ana.quispe@correo.com" falló 5 veces seguidas en el último minuto
    Cuando intenta iniciar sesión con la contraseña correcta
    Entonces se rechaza el acceso por exceso de intentos
    Y se informa que debe esperar un minuto para volver a intentarlo

  @HU-02 @RF-02 @RN-16 @caso-error
  Escenario: Un usuario inactivo no puede iniciar sesión
    Dado que el usuario "jorge.villca@correo.com" tiene el estado "inactivo"
    Cuando intenta iniciar sesión con su contraseña correcta
    Entonces se rechaza el acceso con el mensaje "Credenciales incorrectas"

  # ---------------- HU-03 Cerrar sesión ----------------
  @HU-03 @RF-02 @camino-feliz
  Escenario: Cerrar sesión impide el acceso a páginas protegidas
    Dado que "ana.quispe@correo.com" tiene la sesión iniciada
    Cuando cierra sesión
    Entonces vuelve a la pantalla de inicio de sesión
    Y al abrir la página "Mis reservas" es redirigida al inicio de sesión
