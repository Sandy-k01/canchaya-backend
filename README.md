# CanchaYa — Sistema de reserva de canchas deportivas

**Taller de Sistemas III — Universidad Boliviana de Informática, Sub Sede La Paz**
**Estudiante:** Silva Choque Samdra

Sistema para reservar las canchas de un complejo deportivo: **6 canchas (2 de fútbol, 2 de básquet y 2 de tenis)**, cada una con su horario por día de la semana.

## Etapas del proyecto

| Etapa | Contenido | Dónde está |
|---|---|---|
| Etapa 1 (primer parcial) | Aplicación Laravel con API de login (Sanctum), frontend Quasar, documentación inicial | Este repositorio y `canchaya-frontend` |
| Etapa 2 (segundo parcial) | Continuación del mismo sistema: PRD v2 con las 6 canchas, 15 historias de usuario, modelo ER, base de datos, BDD, trazabilidad y bitácora de IA | `docs/`, `database/`, `features/` |

La documentación de la etapa 1 se conserva en `docs/etapa-1/`. El PRD v2 (sección 12) explica qué se conservó y qué cambió, con la equivalencia de requisitos, reglas e historias.

## Entregables de la etapa 2

| Entregable | Ubicación |
|---|---|
| PRD | `docs/PRD.md` |
| Historias de usuario (15) | `docs/historias-usuario.md` y `docs/historias-usuario/` |
| Modelo entidad-relación (imagen) | `docs/modelo-er/diagrama-er.png` |
| Fuentes del diagrama | `docs/modelo-er/diagrama-er.dbml` y `diagrama-er.dot` |
| Diccionario de datos y normalización | `docs/modelo-er/diccionario-datos.md` |
| Script de la base de datos | `database/schema.sql` |
| Datos de prueba | `database/seed.sql` |
| Escenarios BDD (Gherkin) | `features/*.feature` |
| Trazabilidad | `docs/trazabilidad.md` |
| Bitácora de uso de IA | `docs/bitacora-ia.md` |

## Cómo ejecutar

**Aplicación (etapa 1)**
```bash
composer install
copy .env.example .env      # y configurar la conexión a PostgreSQL
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan serve           # http://localhost:8000
```
El frontend Quasar está en el repositorio `canchaya-frontend` (`npm install` y `npm run dev`, puerto 9000).

**Base de datos del diseño (etapa 2).** Probada en PostgreSQL 16.2. Usar una base **vacía y distinta** de la de la aplicación, porque `schema.sql` crea tablas con los mismos nombres:
```bash
createdb db_canchaya_diseno
psql -d db_canchaya_diseno -f database/schema.sql
psql -d db_canchaya_diseno -f database/seed.sql
```
En Windows se puede hacer desde pgAdmin (Query Tool): crear la base, abrir y ejecutar `schema.sql` y luego `seed.sql`.

**Escenarios BDD** (requiere Node.js):
```bash
npm install --save-dev @cucumber/cucumber
npx cucumber-js --config cucumber.cjs --dry-run --format summary
```
Resultado esperado: `89 scenarios (89 undefined)`. Son 62 definiciones que Cucumber expande a 89 casos con las tablas de ejemplos; los pasos aún no están implementados.

## Alineación pendiente entre la aplicación y el diseño

La aplicación de la etapa 1 usa un modelo más simple que `database/schema.sql` (por ejemplo, el deporte es un texto y no existe la tabla de horarios). La tabla de diferencias está en `docs/PRD.md`, sección 12.5. Migrar la aplicación al diseño completo es el siguiente paso.
