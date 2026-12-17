import http from 'k6/http';
import { check } from 'k6';

export const options = { vus: 5, duration: '20s', thresholds: { http_req_duration: ['p(95)<500'], checks: ['rate>0.99'] } };
const API = 'http://127.0.0.1:8000/api';

export function setup() {
  const r = http.post(`${API}/login`, JSON.stringify({ email: 'ana@correo.com', password: __ENV.CLAVE }),
    { headers: { 'Content-Type': 'application/json', Accept: 'application/json' } });
  return { token: r.json('token') };
}

export default function ({ token }) {
  const fecha = new Date(Date.now() + 86400000).toISOString().slice(0, 10);
  const r = http.get(`${API}/disponibilidad?fecha=${fecha}`, { headers: { Authorization: `Bearer ${token}`, Accept: 'application/json' } });
  check(r, { 'estado 200': (x) => x.status === 200 });
}
