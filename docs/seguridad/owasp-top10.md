# Mapeo OWASP Top 10:2025
| Categoría | Cómo se mitiga | Lo que falta |
|---|---|---|
| A01 Broken Access Control | auth:sanctum, soloAdmin, filtro por dueño (app/Http/Controllers/Api/ReservaController.php:194) | Pruebas de acceso de las demás historias |
| A02 Security Misconfiguration | Secretos en .env | APP_DEBUG=false, cabeceras, CORS |
| A03 Software Supply Chain Failures | Archivos lock | SCA (composer audit, npm audit) sin ejecutar |
| A04 Cryptographic Failures | Contraseñas con hash (app/Models/User.php:33) | HTTPS en despliegue |
| A05 Injection | ORM, bindings, escape de LIKE (app/Support/Reglas.php:99) | SAST y DAST |
| A06 Insecure Design | Reglas en Reglas.php, bloqueo e índice único | Límite de 3 bajo concurrencia |
| A07 Authentication Failures | Límite de intentos (routes/api.php:13), logout | Expiración de token, política de contraseñas |
| A08 Software or Data Integrity Failures | Commits y revisión humana | Protección de main y pipeline |
| A09 Security Logging and Alerting Failures | Autor y motivo de cancelación | Registro de eventos de seguridad y alertas |
| A10 Mishandling of Exceptional Conditions | Validaciones con mensajes; transacción al reservar | Revisar el catch genérico de QueryException al reservar |
