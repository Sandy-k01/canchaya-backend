# Decisiones de arquitectura
Redactadas al final del proyecto a partir del código. Confirmar antes de defenderlas.

## ADR-001 Laravel, Vue/Quasar y PostgreSQL
- Estado: aceptada
- Contexto: Se necesita una API y una interfaz web con datos relacionales.
- Decisión: Laravel para la API, Quasar para la interfaz y PostgreSQL.
- Alternativas: Node con Express; MySQL.
- Consecuencias: Dos repositorios que mantener; índice único parcial disponible.

## ADR-002 Autenticación con tokens Sanctum
- Estado: aceptada
- Contexto: El frontend está separado de la API.
- Decisión: Tokens Bearer de Sanctum.
- Alternativas: Sesión con cookies; JWT.
- Consecuencias: Revocables al cerrar sesión; sin expiración configurada (pendiente).

## ADR-003 Sesión guardada en localStorage
- Estado: aceptada
- Contexto: La sesión debe sobrevivir a recargar la página.
- Decisión: Guardar token y usuario en localStorage.
- Alternativas: Cookie HttpOnly; solo memoria.
- Consecuencias: Simple, pero un XSS podría leer el token.

## ADR-004 Reglas de negocio y concurrencia
- Estado: aceptada
- Contexto: Evitar reservas solapadas y reglas dispersas.
- Decisión: Reglas en app/Support/Reglas.php, bloqueo al reservar e índice único.
- Alternativas: Validar solo en el frontend; restricción de exclusión.
- Consecuencias: Reglas probables por unidad; el límite de 3 aún puede competir.

## ADR-005 Ejecución local y pruebas en base separada
- Estado: aceptada
- Contexto: Aún no hay servidor de despliegue.
- Decisión: Ejecución local; BDD en canchaya_bdd con reloj fijo solo en APP_ENV=bdd.
- Alternativas: Docker Compose; base compartida.
- Consecuencias: No borra datos reales; Docker y pipeline quedan pendientes.
