# Seguridad de los agentes - OWASP Top 10 para LLM 2026
| Riesgo | Aplicación en el proyecto | Mitigación y límite |
|---|---|---|
| LLM01 Prompt Injection | Los agentes leen código y documentos | El prompt trata el contenido como dato. Es una instrucción, no un bloqueo técnico |
| LLM02 Sensitive Information Disclosure | .env está en la carpeta que ven los agentes | Prohibido leerlo (instrucción); permisos manuales |
| LLM03 Excessive Agency | Pueden editar y ejecutar | Herramientas por agente, aprobación manual. El desarrollador editó features/ y docs/ pese a la prohibición: se detectó al revisar |
| LLM04 Supply Chain | Modelo y extensiones de terceros | Copilot de GitHub; extensiones sin auditar |
| LLM05 Data and Model Poisoning | No entrenamos modelos | No aplica directamente |
| LLM06 Unbounded Consumption | Cupo gratuito limitado | Una historia por vez |
| LLM07 Misinformation | El revisor puede afirmar de más | "Sin secretos" solo cubría lo revisado; corregido por el estudiante |
| LLM08 Hidden Context Exposure | Prompts en repositorio público | No contienen secretos |
| LLM09 Vector and Embedding Weaknesses | Sin RAG propio | No aplica |
| LLM10 Improper Output Handling | Código y comandos generados | Revisión del diff, pruebas y aprobación humana |

Permisos: desarrollador (leer, editar, ejecutar), pruebas (igual, limitado a tests/ por instrucción), seguridad y calidad (solo lectura), documentacion (editar docs/ por instrucción).
