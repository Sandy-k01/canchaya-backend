Hallazgo	Severidad	Evidencia	Resultado

Autorización correcta	Sin hallazgo	ReservaController.php usa auth:sanctum; clientes solo acceden a reservas propias y administradores a todas.	APROBADO

Motivo obligatorio y validado	Sin hallazgo	Requiere texto de 3–255 caracteres, lo recorta y lo guarda en un campo explícito; no hay mass assignment inseguro.	APROBADO

Condición de carrera al cancelar	Media	ReservaController.php verifica el estado, pero hace un update sin bloqueo ni actualización condicional. Dos solicitudes concurrentes podrían sobrescribir el autor o motivo original.	Hallazgo funcional

Auditoría nullable en BD	Baja	Migración permite motivo\_cancelacion y cancelada\_por nulos. La API los exige, pero la base no garantiza RN-18 ante usos internos directos.	Hallazgo defensivo

Secretos expuestos	Sin hallazgo	No se encontraron secretos.	APROBADO

SAST/SCA/DAST	NO VERIFICADO	No existen reportes todavía.	Pendiente

VEREDICTO: APROBADO



No se encontraron hallazgos críticos, altos ni secretos. La condición de carrera media y el nullable defensivo deberían corregirse en una revisión posterior.





