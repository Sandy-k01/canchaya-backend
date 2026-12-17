# Reflexión crítica (borrador: reescribir con tus palabras)

## Qué hicieron bien los agentes y en qué fallaron
En HU-11 el desarrollador notó que la historia y los escenarios no mencionaban el motivo de cancelación. El agente de pruebas no aprobó sin medir la cobertura y el de calidad no inventó métricas. El de seguridad encontró una condición de carrera que yo no había visto.
El desarrollador no respetó sus límites: modificó features/ y docs/ y quiso hacer un commit; lo omití hasta revisar el diff. El de seguridad aprobó y escribió que no había secretos, cuando las contraseñas antiguas siguen en el historial.

## Defectos introducidos o evitados por la IA
Con ayuda de IA las contraseñas de práctica terminaron escritas en el seeder y el repositorio. Esa mala práctica afecta todavía al historial. También la IA ayudó a detectar la condición de carrera. No puedo afirmar qué habría pasado desarrollando a mano.

## Qué cambiaría
Impedir por configuración, y no solo por instrucciones, que cada agente escriba fuera de su carpeta; instalar la medición de cobertura y el pipeline antes de ejecutar los agentes; y empezar por varias historias pequeñas en lugar de dejarlo para el final.

## Cuánto control tuve
Aprobé cada comando, revisé el diff de los escenarios, omití un commit y corregí una conclusión. Pero varios archivos, incluidos los pasos BDD y estos documentos, los generó Claude; solo controlo lo que puedo explicar. Solo una historia recorrió el ciclo completo y quedó sin aprobar.
