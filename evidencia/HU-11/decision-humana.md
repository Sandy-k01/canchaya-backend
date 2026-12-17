\# Decisión humana - HU-11 (16/12/2026)

Omití el commit del agente desarrollador porque modificó features/reservas.feature,

algo que sus límites prohíben. También editó documentos de docs/.

Decisión final: APRUEBO los cambios. Revisé el diff: el escenario solo agrega el

motivo obligatorio pedido por el docente.



\## Rechazo del agente de pruebas

Veredicto: RECHAZADO porque no se midió la cobertura (umbral 70 %).

Las 4 pruebas unitarias y los 7 escenarios BDD de HU-11 pasaron.

Decisión: continúo la revisión con la cobertura como PENDIENTE. No cambio

el umbral ni considero aprobada esta etapa.



\## Corrección al agente de seguridad

"Sin secretos" solo vale para lo que revisó. Las contraseñas antiguas

siguen en el historial de Git (pendiente de limpiar).



\## Rechazo del agente de calidad

Rechazado por métricas sin medir (cobertura, duplicación, mantenibilidad,

p95 y accesibilidad). Acepto el rechazo: HU-11 queda PENDIENTE de calidad

y no la integro a main.



