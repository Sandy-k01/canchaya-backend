# Bitácora de uso de IA

> Documento personal de la estudiante. Revisa que cada afirmación corresponda a lo que realmente ocurrió en tu trabajo y complétalo donde se indica.

## 1. Herramientas de IA usadas

| Herramienta | Modelo / versión | Uso |
|---|---|---|
| Claude (Anthropic), en claude.ai | Claude Sonnet 5.5 | Asistente principal: análisis de documentos del docente, redacción y revisión de artefactos, generación de scripts y comprobaciones |
| Agentes del docente (archivos de instrucciones) | `PRD.md`, `02_agente_historia_usuario.md`, `03_agente_modelo_ER_BD.md`, `04_agente_BDD.md` | Definen el formato de cada entregable |

Herramientas de verificación (no son IA): PostgreSQL 16.2 embebido para ejecutar los scripts SQL, Graphviz para dibujar el diagrama y Cucumber.js para validar los archivos `.feature`.

## 2. Prompts y agentes principales por entregable

| Entregable | Insumos entregados a la IA | Instrucción principal |
|---|---|---|
| PRD | Agente `PRD.md`, enunciado del segundo parcial, observación del docente | Mejorar el PRD especificando cuántas canchas hay, para qué deportes y sus horarios por cancha (ejemplo del docente: 6 canchas, 2 de básquet, 2 de fútbol, 2 de tenis) |
| Historias de usuario | Agente `02_agente_historia_usuario.md`, PRD | Generar historias con RF, MoSCoW, puntos de historia, criterios de aceptación e INVEST |
| Modelo ER y base de datos | Agente `03_agente_modelo_ER_BD.md`, `03_Entidad-Relacion_y_BD.pdf`, PRD, historias | Diagrama ER en imagen, diccionario de datos, normalización, `schema.sql` y `seed.sql` para PostgreSQL con convenciones Laravel |
| BDD | Agente `04_agente_BDD.md`, `04_Cucumber.pdf`, historias | Escenarios Gherkin en español con esquemas y ejemplos, ejecutables con Cucumber.js |
| Trazabilidad | Todos los anteriores | Tabla requisito → historia → entidades → escenario, generada leyendo las etiquetas de los `.feature` |

## 3. Errores o deficiencias de la IA y cómo se corrigieron

| # | Error o deficiencia de la IA | Cómo se detectó | Cómo se corrigió |
|---|---|---|---|
| 1 | Indicó crear el proyecto con `laravel new`, que hoy instala Laravel 13 (exige PHP 8.3 o más), pero XAMPP instala PHP 8.2 | Al verificar las versiones antes de ejecutar la instalación | Se creó el proyecto fijando Laravel 12: `composer create-project laravel/laravel:^12.0` |
| 2 | En la primera etapa presentó la conexión frontend–backend y el login en Quasar como un paso posterior, y una diapositiva ("Garantías") daba a entender que las reglas de reserva ya funcionaban cuando solo estaban diseñadas | Al contrastar con lo que pidió el docente (login en Quasar) y al revisar la presentación | Se implementó una API con Laravel Sanctum y el login en Quasar, y la diapositiva pasó a distinguir "Implementado" de "Diseñado" |
| 3 | El catálogo de canchas era insuficiente ("Cancha 1" y "Cancha 2" sin deporte ni horarios) | Observación del docente | Se rediseñó: catálogo de deportes, 6 canchas, horarios por cancha y día, y nuevas reglas (RN-05, RN-15) |
| 4 | El primer diseño de la base de datos evitaba el solape de reservas con una restricción `EXCLUDE USING gist`, que necesita la extensión `btree_gist` | Al ejecutar el script en un PostgreSQL de prueba, la extensión no estaba disponible | Se reemplazó por un trigger con bloqueo por cancha más un índice único parcial, y se probó incluso con dos reservas simultáneas |
| 5 | La primera imagen del diagrama ER dibujó las cardinalidades invertidas (patas de gallo del lado "1") | Al inspeccionar la imagen generada | Se corrigió el trazado y se verificó de nuevo cada relación |
| 6 | En la entrega anterior pidió repetir comprobaciones que no eran necesarias y la demora costó parte de la nota | Al perderse el plazo de entrega | Decisión posterior: subir primero el trabajo al repositorio y verificar después |
| 7 | El primer modelo mezclaba idiomas (`name` junto a campos en español), no registraba quién creaba o modificaba canchas y horarios, y no guardaba el motivo de una cancelación | Revisión externa del diagrama ER | Se renombró `name` a `nombre`, se agregaron `created_by`, `updated_by` y `motivo_cancelacion` (regla RN-18) y se limpió el trazado del diagrama; los demás puntos de la revisión se evaluaron y se documentaron en el diccionario de datos |
| 8 | Entregó la segunda etapa como un proyecto aparte, con otro repositorio y otra numeración, cuando el docente pidió continuar el CanchaYa de la primera etapa | El docente lo observó al revisar la entrega | Todo se integró en el repositorio de la etapa 1: la etapa 1 pasó a `docs/etapa-1/`, se agregó la equivalencia de requisitos, reglas e historias, y se documentó qué falta alinear en la aplicación |

## 4. Decisiones tomadas en contra de lo que sugirió la IA

<!-- COMPLETAR con decisiones REALES tuyas. No copies ejemplos que no ocurrieron. -->

| # | Qué sugirió la IA | Qué decidí yo | Justificación |
|---|---|---|---|
| 1 | [COMPLETAR] | [COMPLETAR] | [COMPLETAR] |
| 2 | [COMPLETAR] | [COMPLETAR] | [COMPLETAR] |

## 5. Qué se verificó realmente

- `schema.sql` y `seed.sql` se ejecutaron en PostgreSQL 16.2 sin errores, con pruebas de las reglas (solape, horario, duración, mantenimiento, correo duplicado y reserva simultánea). **No se ejecutaron en PostgreSQL 18**, que es la versión instalada en el proyecto.
- El diccionario de datos y el diagrama se compararon automáticamente con las 54 columnas de la base creada.
- Los archivos `.feature` se validaron con `cucumber-js --dry-run` (62 definiciones, 89 casos tras expandir los ejemplos). Los pasos **no están implementados**, por eso aparecen como "undefined".
