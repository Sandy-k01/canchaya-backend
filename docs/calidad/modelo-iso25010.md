# Modelo de calidad ISO/IEC 25010

Umbrales propuestos (los ejemplos del enunciado); confirmarlos.

|Característica|Métrica|Herramienta|Umbral|Resultado|Cumple|
|-|-|-|-|-|-|
|Adecuación funcional|Escenarios BDD de HU-11 aprobados|Cucumber|100 %|7 de 7|Sí (solo HU-11)|
|Fiabilidad|Pruebas unitarias aprobadas|PHPUnit|100 %|4 de 4|Sí|
|Fiabilidad|Cobertura|PHPUnit con PCOV o Xdebug|>= 70 %|No medido|Pendiente|
|Seguridad|Hallazgos altos o críticos|Revisión del agente; faltan SAST, SCA, DAST|0|0 en la revisión de HU-11; H-02 abierto|Pendiente|
|Mantenibilidad|Calificación de deuda técnica|SonarCloud|A|No medido|Pendiente|
|Mantenibilidad|Duplicación|SonarCloud|< 3 %|No medido|Pendiente|
|Eficiencia|Tiempo de respuesta p95|k6|< 500 ms|No medido|Pendiente|
|Usabilidad|Accesibilidad|Lighthouse|>= 90|No medido|Pendiente|

## Pirámide de pruebas

Unitarias: 4 de cancelación. Aceptación: BDD de HU-11. Integración, extremo a extremo y carga: pendientes. Los BDD de las otras historias no tienen pasos.



\## Resultados del pipeline (ejecución #2, commit b95b2e0)

Actualizan las filas marcadas arriba como pendientes.

\- Cobertura: cumple el umbral de 70 %.

\- Duplicación en app/: cumple, menor a 3 % (jscpd).

\- Tiempo de respuesta p95 de disponibilidad: cumple, menor a 500 ms (k6).

\- BDD de HU-11 y pruebas de integración: aprobadas.

\- Pendiente: mantenibilidad (SonarCloud), accesibilidad y pruebas E2E.



\## Accesibilidad (Lighthouse, 17/12/2026)

\- Pantalla de inicio de sesión (escritorio): 100 puntos. Umbral: >= 90. Cumple.

\- Alcance: solo esa pantalla y solo comprobaciones automáticas; faltan las otras páginas

&#x20; y 10 revisiones manuales.





\## Prueba E2E (Playwright, 17/12/2026)

\- Archivo: e2e/login.spec.js en el repositorio del frontend.

\- Flujos: un cliente inicia sesión y una contraseña incorrecta no permite entrar.

\- Resultado: 2 de 2 aprobadas (ejecución local contra backend y frontend).

\- Alcance: solo el inicio de sesión; faltan los flujos de reservar y cancelar.

