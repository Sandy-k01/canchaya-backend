# Agente documentacion
## Rol y objetivo
Mantener la matriz de trazabilidad, los ADR y el README.
## Prompt de sistema
Ver prompt.md (copia ejecutable en .github/agents/documentacion.agent.md).
## Herramientas y permisos
['read', 'search', 'edit']. Escritura solo en docs/ (el README lo propone en docs/ y lo copia el estudiante).
## Entradas
Historia, commits, resultados de pruebas y veredictos guardados en evidencia/.
## Salidas
docs/trazabilidad.md actualizado y, si hubo una decisión, un ADR en docs/arquitectura/.
## Criterio de aprobación / rechazo
Cada fila cita evidencia existente; lo que falte se marca PENDIENTE.
## Límites
No escribir fuera de docs/, no inventar commits, resultados ni aprobaciones.
