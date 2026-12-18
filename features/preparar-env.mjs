// Crea .env.bdd a partir de .env, apuntando a una base de datos de pruebas aparte.
import { readFileSync, writeFileSync } from 'node:fs';

const cambios = {
  APP_ENV: 'bdd',
  DB_DATABASE: 'canchaya_bdd',
  DB_URL: '',
  CACHE_STORE: 'array',
  SESSION_DRIVER: 'array',
  CANCHAYA_AHORA: '"2026-12-02 10:00"'
};
const lineas = readFileSync('.env', 'utf8')
  .split(/\r?\n/)
  .filter((l) => !(l.split('=')[0].trim() in cambios));
const nuevas = Object.entries(cambios).map(([k, v]) => `${k}=${v}`);
writeFileSync('.env.bdd', [...lineas, ...nuevas].join('\n') + '\n');
console.log('.env.bdd creado (base de datos: canchaya_bdd)');
