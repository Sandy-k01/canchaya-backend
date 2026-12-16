# Sistema de agentes de CanchaYa

## Flujo
```mermaid
flowchart LR
  H[Historia + BDD] --> D[Desarrollador]
  D --> P[Pruebas]
  P --> S[Seguridad]
  S --> C[Calidad]
  C --> E{Aprobacion humana}
  E -->|aprueba| M[Pull request y merge]
  E -->|rechaza| D
  P -->|rechaza| D
  S -->|rechaza| D
  C -->|rechaza| D
  M --> Doc[Documentacion]
```

## Puntos de control humano
El estudiante elige la historia, revisa cada veredicto y el diff, puede corregir o rechazar a un agente, y es el único que hace push y merge.

## Plataforma y justificación
GitHub Copilot en VS Code con agentes personalizados: tiene plan gratuito, permite limitar las herramientas por agente y versionar los prompts. La orquestación es manual (el estudiante cambia de agente).

## Seguridad de los agentes (OWASP LLM)
- Inyección de prompts: el contenido leído se trata como dato; los revisores no pueden editar ni ejecutar.
- Información sensible: prohibido leer .env; la evidencia se revisa antes de subirla.
- Agencia excesiva: cada agente tiene solo las herramientas necesarias. El límite por carpeta o rama es una instrucción, no un bloqueo técnico: se verifica con git status y git diff.
- Confianza ciega: otro agente revisa, se ejecutan pruebas y aprueba un humano.
