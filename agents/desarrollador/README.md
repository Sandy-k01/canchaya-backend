# Agente desarrollador
## Rol y objetivo
Implementar una historia de usuario a partir de sus criterios de aceptación y escenarios BDD.
## Prompt de sistema
Ver prompt.md (copia ejecutable en .github/agents/desarrollador.agent.md).
## Herramientas y permisos
['read', 'search', 'edit', 'execute']. Lectura y escritura solo en una rama feature/HU-XX. Ejecución para git y pruebas. Nunca main.
## Entradas
ID de la historia, sus criterios y sus escenarios en features/.
## Salidas
Código, commits en la rama y resumen: archivos cambiados, criterios cubiertos, dudas.
## Criterio de aprobación / rechazo
Entrega para revisión solo si cada criterio tiene código asociado. No se autoaprueba.
## Límites
No trabajar en main, no hacer push ni merge, no modificar features/ ni pruebas para que pasen, no tocar .env.
