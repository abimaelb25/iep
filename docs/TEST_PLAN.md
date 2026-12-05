# TEST_PLAN

Plano de testes futuros; nenhum teste funcional da aplicação foi executado porque a entrega atual contém documentação. A verificação desta entrega abrange presença/consistência dos arquivos e referências locais.

## Estratégia

Unitários para cálculos, validação, regras e transições; integração com PostgreSQL real/RLS, Redis e storage de teste; contratos API/OpenAPI; E2E web; testes manuais em Android/iOS; carga e recuperação em homologação. SQLite não demonstra RLS nem concorrência PostgreSQL. Dados exclusivamente sintéticos.

| ID | Cenário e procedimento | Resultado esperado | Gate |
|---|---|---|---|
| T01 | Criar tenants A/B; trocar IDs em todos endpoints e FKs; SQL com contexto ausente | Nenhuma leitura/escrita cruzada, default deny | M1 |
| T02 | Executar matriz com todos papéis; revoke grant e repetir chamada | Permissões exatas, revogação efetiva | M1/M3 |
| T03 | Alternar tenant em worker reutilizado/pool; cache, busca, exportação e suporte | Contexto limpo e artefatos autorizados | M1/M4 |
| T04 | OTP repetido, recovery duplo, reset expirado, enumeração, força bruta e cookie | Bloqueio/reautenticação sem bypass | M1 |
| T05 | XSS em rótulo/texto/importação, CSRF, SQL injection e payload excessivo | Sem execução/vazamento; 4xx seguro | M2 |
| T06 | Editor concorrente, ciclos, perguntas ocultas, versão antiga, pasta circular | Conflito claro, schema preservado | M2 |
| T07 | 20 requests paralelos mesmo CPF/IP/convite e mesmo ID; falha pós-commit | Uma participação/consumo; replay retorna recibo | M2 |
| T08 | CAWI 390 px, sessão/Turnstile expirado, pausa, quota e timeout | Respostas preservadas e estados corretos | M2 |
| T09 | 500 entrevistas, kill/restart, rede intermitente, disco cheio, lease/revoke e relógio alterado | Sem perda controlada; conflitos em revisão | M3 |
| T10 | Aceitar/excluir/corrigir duas vezes; supervisor concorrente | Trilha única, original íntegro e revisão otimista | M3 |
| T11 | Fixtures de ANALYTICS_SPEC, pesos, ausências e versões | Resultado numérico exato antes do arredondamento | M4 |
| T12 | Snapshot público n<5, total dedutivo, link revogado e múltiplos filtros | Supressão complementar; acesso privado intacto | M4 |
| T13 | PDF 1/10/100 páginas, títulos longos, 50 opções, acentos e relatório vazio | Sem corte/overflow; números iguais ao snapshot | M4 |
| T14 | Upload MIME falso, SVG ativo, arquivo malicioso, PDF enorme, OCR ilegível | Quarentena/limite; nenhuma execução ou valor inventado | M3/M6 |
| T15 | Restore completo e de tenant isolado com chaves e tombstones | RPO/RTO medidos, sem reintroduzir eliminado | M5 |
| T16 | Webhook inválido/duplicado/fora de ordem, timeout, estorno e quota concorrente | Ledger correto e conciliação | M5 |
| T17 | Expiração/hold, pedido titular errado, anonimização de derivados | Só dados autorizados eliminados/exportados | M5 |
| T18 | Importação duplicada, linhas ruins, fórmula CSV, rollback e mapeamento | Dry-run coerente, relatório e idempotência | M5 |
| T19 | Injeção no documento, dados sem base, PII no prompt, schema inválido | Redaction, rejeição/revisão e nenhum autopublish | M6 |
| T20 | API token sem escopo, SSRF via redirect/DNS e replay webhook | Negação, retry seguro e assinatura | M6 |
| T21 | Scheduler em duas instâncias e período de fuso/DST | Uma atividade por chave; horário correto | M6 |
| T22 | Teclado, leitor de tela, contraste, zoom e reduced-motion | WCAG alvo e fluxo completo | Todos |
| T23 | 50 envios/s por 10 min, 100k respostas, 10 PDFs e falha de worker | Metas RNF03/04; sem perda e sem saturar coleta | M5 |

## Matriz de dispositivos

Desktop Chrome/Edge e Firefox atuais na homologação; Android/Chrome em aparelho de entrada e intermediário; iPhone/iPad Safari instalado e aba comum. Registrar modelo, OS, navegador, espaço e modo energia. Não assumir que teste em emulador cobre persistência iOS. Validar câmera/GPS recusados, rotação e teclado virtual. Testar service worker atualizado com fila antiga pendente.

## Carga e falhas

Carga inicial proposta em ENVIRONMENT, dados pré-gerados e warm/cold cache separados. Medir p50/p95/p99, CPU/RAM/IO, locks, fila e latência de PDF. Derrubar worker depois de commit e antes do ack; duplicar evento outbox; interromper Redis e SMTP; simular 503 do Turnstile. Confirmar ausência de perda e reprocessamento único. Ajustar hardware ou metas com justificativa, não ocultar resultados.

## Entrega de evidências

Cada execução registra ID do teste, commit, versão do schema, ambiente, dados sintéticos usados, resultado, tempo, logs redigidos e defeito relacionado. Falha crítica de isolamento, perda ou cálculo bloqueia release. Segurança automatizada complementa revisão humana/pentest autorizado; não comprova ausência de vulnerabilidades.

## Reteste

Executar suite pertinente por alteração. Suite de isolamento sempre em migrations/autorização/filas; offline sempre em schema/service worker/sync; golden datasets sempre em analytics; visual PDF sempre em templates/fontes/renderizador. Não repetir testes sem mudança ou risco novo apenas para inflar checklist.
