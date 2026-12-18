# Reflexión crítica

## Qué hicieron bien los agentes y en qué fallaron
Recorrí el ciclo con la historia HU-11, Cancelar Reserva. El agente desarrollador notó que ni la historia ni los escenarios mencionaban el motivo de cancelación pedido por el docente. El de seguridad encontró una condición de carrera que yo no había visto: dos cancelaciones simultáneas podían sobrescribir el autor y el motivo. El de pruebas no aprobó sin medir la cobertura y el de calidad no inventó las métricas que faltaban.

También fallaron. El desarrollador modificó features/ y docs/, aunque lo tenía prohibido, y quiso hacer un commit; lo omití hasta revisar los cambios. El agente de seguridad aprobó e indicó que no había secretos, pero solo había revisado una parte: las contraseñas antiguas siguen en el historial.

## Defectos introducidos o detectados por la IA
Con ayuda de IA, las contraseñas de práctica terminaron escritas en el repositorio. Las quité de los archivos, pero el historial sigue siendo un problema abierto. La IA también ayudó a detectar y corregir la condición de carrera. Las librerías vulnerables no las detectó un agente, sino las herramientas del pipeline (composer audit y npm audit). No puedo asegurar qué habría pasado desarrollando todo a mano.

## Qué cambiaría en el diseño de los agentes
Bloquearía por configuración, y no solo con instrucciones, que cada agente escriba fuera de su carpeta. Tendría el pipeline y la medición de cobertura desde el inicio, para que los revisores juzguen con datos. Empezaría antes y con varias historias pequeñas.

## Cuánto control tuve
Aprobé comandos, revisé los cambios de los escenarios, omití un commit, corregí una conclusión del agente de seguridad y decidí no integrar la HU-11 a main mientras calidad la rechazaba. Mi control tuvo límites: Claude generó los agentes, los pasos BDD, el pipeline, las pruebas de integración y los borradores de documentación, incluida esta reflexión a partir de lo ocurrido. Solo controlo de verdad lo que puedo revisar y explicar.

Solo una historia recorrió el ciclo completo. Después el pipeline midió cobertura, duplicación y tiempo de respuesta, pero no volví a ejecutar los agentes de pruebas y calidad con esos resultados, por lo que sus rechazos siguen registrados.
