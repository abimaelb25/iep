> Atualização de 05/12/2026: o produto passa a se chamar Instituto EstudeJÁ de Pesquisa — IEP, vinculado à ABS EDUCACAO, PESQUISA, COMERCIO E SERVICOS LTDA (CNPJ 23.156.084/0001-52). Hospedagem prevista: VPS Hostinger; e-mail: HostGator; domínio: pesquisa.estudeja.com.br. Desenvolvimento iniciado; veja [estado do incremento](IMPLEMENTATION_STATUS.md) para distinguir código escrito de requisitos futuros. Este documento preserva o planejamento original abaixo.

# TASKS — backlog implementável

Todas as tarefas estão pendentes. Tamanhos S/M/L são relativos; dividir L em PRs que preservem invariantes. A sequência abaixo segue dependências, não autoriza deploy imediato nem contém código de produção pronto.

| ID | Tarefa / resultado concreto | Depende | Tamanho | Aceite |
|---|---|---|---|---|
| DEV00 | Inventariar VPS, confirmar stack/patches, decisões e CI; criar app base e lockfiles | — | M | ENVIRONMENT validado; build reproduzível |
| DEV01 | Migrations globais/tenant, role runtime e RLS; seed A/B | DEV00 | L | T01,T03 |
| DEV02 | Auth, e-mail, sessão host-only, CSRF, Turnstile, TOTP/recovery | DEV01 | L | AC01/T04 |
| DEV03 | Membership/RBAC/grants, convites, owner e revogação | DEV02 | L | AC02,AC08/T02 |
| DEV04 | Auditoria redigida, contexto de jobs, storage privado e uploads | DEV01 | M | T03,T14 |
| DEV05 | Shell visual original, componentes e navegação acessível | DEV02 | M | W01–W03,T22 |
| DEV06 | Projetos/pastas, busca, tags, favoritos e arquivo | DEV03,DEV05 | M | AC03 |
| DEV07 | Schema de formulário e motor declarativo compartilhado | DEV01 | L | T06 e fixtures de regra |
| DEV08 | Editor, autosave/ETag, preview desktop/mobile | DEV05,DEV07 | L | AC04,W04 |
| DEV09 | Publicação imutável, janelas e canais | DEV06,DEV08 | M | AC05 |
| DEV10 | CAWI, consentimento, idempotência e dedup atômica | DEV02,DEV04,DEV09 | L | AC06/07,T07/08 |
| DEV11 | Atribuições, dispositivos, metas e pacotes assinados | DEV03,DEV09 | M | AC08 |
| DEV12 | PWA, IndexedDB protegida, lease e fila durável | DEV07,DEV11 | L | AC09 parte local |
| DEV13 | Sync por lote, mídia, recibos, conflitos e revogação | DEV10,DEV12 | L | T09 completo |
| DEV14 | Revisão de qualidade, correções imutáveis e outbox | DEV10,DEV13 | M | AC10 |
| DEV15 | Projeções, cálculo, filtros, pesos e snapshots | DEV14 | L | AC11/T11 |
| DEV16 | Dashboard, tabelas e cruzamentos com supressão | DEV15,DEV05 | M | T12,W08 |
| DEV17 | PDF isolado, CSV/XLSX e download autorizado | DEV04,DEV15 | L | AC12/T13 |
| DEV18 | Portal leitor e compartilhamento revogável | DEV16,DEV17 | M | AC13 |
| DEV19 | Retenção, cofre, solicitações e tombstones | DEV04,DEV14,DEV17 | L | AC14/T17 |
| DEV20 | Planos/direitos, ledger, cotas e gateway sandbox | DEV10,DEV03 | L | AC15/T16 |
| DEV21 | Importação dry-run, catálogos e modelos próprios | DEV07,DEV14 | M | AC16/T18 |
| DEV22 | Backup/PITR, restore, alertas, carga e rollback | DEV17,DEV19,DEV20 | L | AC22,T15,T23 |
| DEV23 | Piloto móvel e usabilidade; corrigir defeitos; lançamento gradual | DEV13,DEV18,DEV21,DEV22 | L | Gates G1–G5 |
| DEV24 | OCR local experimental e importação de instrumento | DEV21,DEV04 | L | AC17/T14 |
| DEV25 | Assistentes IA opt-in, redaction, custo e revisão | DEV15,DEV24 | M | AC18/T19 |
| DEV26 | API externa e webhooks assinados | DEV03,DEV14 | M | AC19/T20 |
| DEV27 | Ondas, recorrência e alertas de execução | DEV11,DEV15 | M | AC20/T21 |

## Regras de execução

Cada tarefa deve produzir: migrations/serviços/UI necessários, contrato OpenAPI do módulo, teste positivo e negativo relevante, instrução de operação e atualização documental. Não implementar backend que confia em tenant_id/role recebido do cliente. Não criar todo o visual com dados mock e considerar sistema concluído. Mock deve ser identificado e removido ou isolado por ambiente.

## Primeiro ciclo recomendado

DEV00–DEV04: fundação antes do editor. Resultado demonstrável: duas organizações sintéticas, autenticação com MFA, upload privado e tentativa cross-tenant negada em endpoint e worker. Segundo ciclo: uma pesquisa simples completa, da edição ao recibo, antes de ampliar catálogo de campos.

## Critério de priorização

P0: isolamento, acesso, perda/duplicação, segurança de arquivos, números e recuperação. P1: produtividade de editor, campo e PDF. P2: OCR/IA/conectores/rotinas avançadas. Segurança não vira item premium. Ao descobrir mudança de escopo, revisar PRD/Roadmap, não inserir dependência invisível.
