# Hallazgos

## H-01 Condición de carrera al cancelar (media) - CORREGIDO

* Detectado por el agente de seguridad (evidencia/HU-11/seguridad.md).
* Antes (commit 226ccb8): se comprobaba el estado y luego se actualizaba sin condición.
* Después (commit d64a2cb): actualización solo si sigue 'confirmada' (app/Http/Controllers/Api/ReservaController.php:220).
* Verificación: BDD HU-11 7/7 (evidencia/HU-11/bdd-despues.txt). No se probó concurrencia real.
* Enlaces: https://github.com/Sandy-k01/canchaya-backend/commit/226ccb8 y https://github.com/Sandy-k01/canchaya-backend/commit/d64a2cb

## H-02 Contraseñas de práctica en el historial - ABIERTO

Se quitaron de los archivos actuales (b0d0745) y se cambiaron, pero siguen en commits anteriores.

## H-03 Límite de 3 reservas bajo concurrencia - ABIERTO

Se bloquea la fila de la cancha (app/Http/Controllers/Api/ReservaController.php:130), no la del usuario. Detectado por lectura, sin reproducir.



\## H-04 Dependencias vulnerables (alta y crítica) - CORREGIDO

\- Detectado por el paso SCA del pipeline y reproducido con composer audit y npm audit.

\- Antes (commit 15e60b9): avisos en Laravel, Symfony y paquetes npm; seguridad en rojo.

\- Después (commit b95b2e0): composer audit sin avisos; npm audit fix aplicado.

&#x20; En la revisión previa quedaban 2 avisos moderados de semver, vía Cucumber.

\- Enlaces: https://github.com/Sandy-k01/canchaya-backend/commit/15e60b9 y

&#x20; https://github.com/Sandy-k01/canchaya-backend/commit/b95b2e0



\## Estado de las pruebas automatizadas

\- SAST (Semgrep) y secretos en archivos actuales (Gitleaks): pasaron en la primera ejecución.

\- DAST (OWASP ZAP): ejecutado; falta revisar el reporte reporte-zap.

\- Secretos en el historial: paso informativo, ver H-02.



