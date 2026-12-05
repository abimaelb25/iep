# Roadmap

Estimativas de esforço, não datas prometidas. Referência: 1 desenvolvedor full-stack, apoio parcial de design/QA/operações e validação do produto. Capacidade real e infraestrutura podem alterar duração. Núcleo comercial: aproximadamente 16–22 semanas; extensões após uso real.

| Marco | Duração proposta | Entregas | Dependência / saída |
|---|---|---|---|
| M0 — Fundação de decisão | 1 semana | Revisar documentos, inventariar VPS, fechar arquitetura e matriz de dados | Aprovação técnica e backlog refinado |
| M1 — Identidade e isolamento | 2–3 semanas | Auth, TOTP, organizações, RBAC, auditoria, storage e pipeline | Testes de fuga entre tenants passam |
| M2 — Instrumento e coleta online | 3–4 semanas | Pastas, editor, versão, publicação, CAWI e deduplicação | Duas submissões concorrentes não duplicam |
| M3 — Equipe e campo | 4–5 semanas | Atribuições, PWA, offline, sync, conflitos e qualidade | Piloto em Android e iOS reais aprovado |
| M4 — Análise e entrega | 3–4 semanas | Tabulação, filtros, PDF, exportações e portal leitor | Relatório reproduzível e sem PII indevida |
| M5 — Operação comercial | 3–5 semanas | Planos, cobrança, importação, modelos, backup/restore e observabilidade | Homologação e lançamento gradual |
| M6 — Extensões | Após piloto | OCR, IA, API externa, ondas, áudio e automações | Métricas de uso/custo e revisão de risco |

As faixas de M0–M5 somam 16–22 semanas considerando execução sequencial. Designer e QA podem atuar em paralelo dentro dos marcos; não encurtar gates de segurança por esse motivo.

## Gates

G1: autenticação e isolamento antes de dados reais. G2: publicação/versionamento antes de campo. G3: sincronização e revogação antes de venda de offline. G4: reconciliação de estatística/PDF antes de divulgar resultados. G5: recuperação, cobrança e suporte antes de contratar clientes externos.

## Piloto e rollout

Homologação com dois tenants sintéticos → equipe interna com pesquisa não sensível → 3 produtores convidados → liberação por organização. Flags por módulo, limites conservadores e rollback por release. Incidente de isolamento interrompe imediatamente expansão. Falha de sincronização mantém dados locais e suspende a versão problemática, sem descartar entrevistas.

## Riscos que alteram sequência

PWA em iOS e armazenamento local podem exigir escopo de campo menor ou aplicativo dedicado posterior. VPS compartilhada pode demandar separação de workers e banco. Dados sensíveis aumentam exigências de governança. Métricas devem preceder otimizações; não lançar OCR/IA para compensar falhas do editor ou dos relatórios.
