# OWASP ASVS 5.0, nivel 1 (selección)
Nivel propuesto: 1. **Confirmar con el docente.** Es una selección de requisitos aplicables, no el estándar completo. La descripción está resumida. 'Cumple' se basa en lectura de código salvo que se cite una prueba. El capítulo V16 (logs y errores) no tiene requisitos de nivel 1.

| Requisito | Resumen | Estado | Evidencia |
|---|---|---|---|
| V1.2.4 | Consultas parametrizadas u ORM | Cumple | Eloquent y bindings; app/Support/Reglas.php:99 |
| V1.3.2 | Sin eval ni ejecución dinámica | Pendiente | Falta análisis SAST |
| V2.2.1 | Validación de entradas según negocio | Cumple | app/Http/Controllers/Api/ReservaController.php:198; reglas en CanchaController |
| V2.2.2 | Validación en el servidor | Cumple | app/Http/Controllers/Api/ReservaController.php:198 |
| V3.2.2 | Texto mostrado sin interpretarse como HTML | Cumple | Sin v-html en el frontend (búsqueda) |
| V3.4.1 | Cabecera HSTS | No cumple | No configurada |
| V3.4.2 | CORS restringido | Pendiente | No existe config/cors.php: verificar la cabecera real |
| V3.5.3 | Métodos HTTP adecuados | Cumple | routes/api.php |
| V6.2.1 | Contraseña de 8 caracteres o más | Cumple | app/Http/Controllers/Api/AuthController.php:20 |
| V6.2.2 | El usuario puede cambiar su contraseña | No cumple | No existe la función |
| V6.2.4 | Rechazar contraseñas comunes | No cumple | app/Http/Controllers/Api/AuthController.php:20 solo exige longitud |
| V6.3.1 | Controles contra fuerza bruta | Cumple | routes/api.php:13 |
| V7.2.1 | Token verificado en el servidor | Cumple | routes/api.php:15 |
| V7.2.3 | Token aleatorio y único | Cumple | Laravel Sanctum, app/Http/Controllers/Api/AuthController.php:32 |
| V7.2.4 | Token nuevo y fin del anterior al autenticar | No cumple | Se crea uno nuevo, no se revoca el anterior |
| V7.4.1 | Cerrar sesión invalida el token | Cumple | app/Http/Controllers/Api/AuthController.php:65 |
| V8.2.1 | Acceso por función | Cumple | app/Http/Controllers/Api/CanchaController.php:34 |
| V8.2.2 | Acceso por dato | Cumple | app/Http/Controllers/Api/ReservaController.php:194 |
| V8.3.1 | Autorización en el servidor | Cumple | routes/api.php:15 |
| V11.4.1 | Funciones hash aprobadas | Cumple | app/Models/User.php:33 |
| V13.4.1 | Despliegue sin metadatos .git | Pendiente | No hay despliegue |
| V14.2.1 | Datos sensibles fuera de la URL | Cumple | Credenciales y token van en cuerpo o cabecera |
| V14.3.1 | Limpiar datos del navegador al cerrar sesión | Cumple | canchaya-frontend: src/stores/auth.js:39 |
| V15.1.1 | Plazos para corregir dependencias | No cumple | Sin política |
| V15.3.1 | Devolver solo los campos necesarios | Cumple | paraApi() en los modelos |
