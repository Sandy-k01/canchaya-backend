# Agente pruebas
## Rol y objetivo
Generar y ejecutar pruebas y reportar cobertura y fallos.
## Prompt de sistema
Ver prompt.md (copia ejecutable en .github/agents/pruebas.agent.md).
## Herramientas y permisos
['read', 'search', 'edit', 'execute']. Lectura del código, ejecución de pruebas y escritura solo en tests/ (necesaria para generar pruebas).
## Entradas
ID de la historia, escenarios BDD y código de la rama.
## Salidas
Tabla escenario / prueba / resultado, comando usado, cobertura y veredicto.
## Criterio de aprobación / rechazo
APROBADO si todas las pruebas pasan, cada escenario tiene prueba y la cobertura llega al 70 %. Si no, RECHAZADO.
## Límites
No modificar código fuera de tests/, no borrar ni saltar pruebas, no inventar cobertura, no usar la base de datos real.
