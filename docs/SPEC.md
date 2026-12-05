# SPEC — arquitetura e invariantes

## Decisão arquitetural

Monólito modular Laravel com PHP suportado, PostgreSQL, Redis e arquivos privados S3. Frontend Vue 3/TypeScript com Vite; rotas autenticadas por sessão no mesmo domínio, API JSON para a PWA. Versões exatas e bibliotecas serão fixadas no lockfile após prova de compatibilidade. Laravel 13 é a referência de framework consultada; PHP 8.4 é a linha proposta, sempre com patch suportado e atualizado. PostgreSQL 18 é a referência de banco consultada. Não há aplicação instalada nesta entrega.

Justificativa: Laravel combina com o ambiente do produtor; Vue permite editor e coleta offline com estado explícito; PostgreSQL adiciona RLS como defesa além das políticas da aplicação. MySQL não é escolhido só por familiaridade, pois o plano depende de RLS. Evitar microsserviços até haver gargalo medido. OCR/PDF executam em processos isolados por segurança e consumo.

```mermaid
flowchart TD
  A[Web e PWA] --> B[Proxy TLS]
  B --> C[Aplicação modular]
  C --> D[PostgreSQL com RLS]
  C --> E[Redis e filas]
  E --> F[Workers]
  F --> D
  F --> G[Arquivos privados]
  C --> G
  F --> H[Renderizador PDF isolado]
```

## Módulos e fronteiras

| Módulo | Responsabilidade | Eventos de saída |
|---|---|---|
| Identity | Usuários, sessões, e-mail, MFA, dispositivos | MemberRevoked, SessionRevoked |
| Tenancy | Organização, vínculos, papéis, contexto | TenantSuspended |
| Research | Projetos, pastas, pesquisas, versões, questionários | SurveyPublished, CollectionClosed |
| Collection | Canais, convites, respostas, deduplicação, anexos | SubmissionReceived |
| Fieldwork | Atribuições, pacotes offline, sincronização, quotas | BatchAcknowledged |
| Quality | Revisões, exclusão lógica, motivos, aprovação | SubmissionAccepted, SubmissionExcluded |
| Analytics | Agregados, bases, pesos, cruzamentos e snapshots | SnapshotReady |
| Reporting | Templates, PDF, CSV/XLSX e compartilhamentos | ExportReady |
| Billing | Planos, direitos, cotas, ledger e webhooks | EntitlementsChanged |
| Governance | Retenção, auditoria, incidentes e solicitações | ErasureRequested |

Comunicação interna por serviços e eventos transacionais. Outbox persistida no mesmo commit da resposta; consumidor idempotente. Redis não é fonte definitiva de respostas, créditos ou deduplicação. Integração externa futura via outbox, tentativas com backoff e fila de falhas.

## Invariantes de segurança

- Toda entidade de negócio carrega `tenant_id NOT NULL`; toda relação entre entidades de tenant usa FK composta, impedindo associação cruzada.
- Contexto de tenant vem de vínculo autenticado e validado no servidor. Cabeçalho, URL, token público ou payload apenas indicam recurso, nunca autorizam acesso por si.
- RLS habilitada e forçada em tabelas de tenant; usuário de runtime não é owner, superuser ou BYPASSRLS. Função de migração separada. Cada request/job abre transação e usa `set_config('app.tenant_id', tenant_validado, true)`; ausência de contexto nega acesso. Não usar variável de sessão persistente no pool.
- RLS isola organizações; policies da aplicação restringem papéis, pesquisas e respostas dentro da organização. SQL parametrizado e inventário de tabelas coberto por teste.
- Busca, cache, storage, jobs, dashboards e notificações recebem tenant e escopo de autorização. Revalidar autorização no download e no consumo de jobs.
- Sessão de navegador em cookie host-only, Secure, HttpOnly, SameSite=Lax, prefixo `__Host-`; não compartilhar cookie com outros subdomínios EstudeJÁ. CSRF em mutações e CORS fechado.
- Administrador de plataforma não consulta respostas rotineiramente. Acesso excepcional depende de concessão registrada, prazo e motivo; nunca de parâmetro `is_admin` enviado pelo cliente.

## Modelo de execução de formulários

Draft com revisão inteira e `If-Match`. Publicação valida esquema, referências, grafo sem ciclos, campos obrigatórios, política de coleta e limites. Compila um JSON canônico e hash SHA-256; grava versão imutável, perguntas/opções e regras. Pacote é compartilhado pelo preview, cliente móvel e validação no servidor.

Regra declarativa: operadores `eq`, `neq`, `in`, `gt`, `gte`, `lt`, `lte`, `answered`, grupos `all/any`; ações `show`, `require`, `jump`, `finish`. Saltos apenas para frente no núcleo. Mudança de condição limpa respostas ocultadas após aviso, e servidor rejeita respostas para questões não elegíveis. Ausência, recusa, não sabe e não aplicável são códigos distintos, não zero.

Cálculos usam AST com whitelist (`sum`, `avg`, `min`, `max`, `round`, operações aritméticas) e limites de profundidade/operações. Nunca `eval`, PHP/JS arbitrário, SQL ou regex ilimitada fornecida pelo cliente. Resultado calculado é recomputado no servidor; valores do cliente são apenas prévia.

## Estados

Pesquisa: `draft → published → paused → published → closed → archived`; `closed` pode abrir uma nova onda, nunca alterar retrospectivamente janela encerrada. Versão: `draft → published → retired`; versão publicada não muda. Anexo obrigatório pendente impede envio definitivo.

Resposta local: `draft → queued → syncing → acknowledged`; falha recuperável volta a queued; conflito segue para `needs_review`. Resposta no servidor: `submitted → accepted | quarantined | rejected`; accepted pode ir a excluded mediante revisão; excluded pode voltar a accepted com motivo e revisão. Valores originais permanecem imutáveis; correção gera revisão aprovada e atualização de `dataset_revision`.

Exportação: `queued → running → ready | failed → expired`. Publicação de relatório é ação separada da geração.

## Transação de submissão

1. Resolver pesquisa/canal e autorizar; aplicar tamanho, taxa, janela, versão e verificação humana quando pública.
2. Consultar idempotência: chave existente + mesmo hash devolve recibo original; chave igual + corpo diferente dá 409.
3. Validar respostas, consentimentos aplicáveis, anexos limpos, campos e regras da versão.
4. Em transação, bloquear contadores de quota/plano, reservar chaves de deduplicação, inserir resposta, respostas por item, consumo e outbox.
5. Commit; retornar recibo sem dados pessoais. Qualidade decide accepted/quarantined; projeções atualizam a revisão analítica.

Reservas de IP/CPF e convite são únicas no banco. Erro reverte toda a transação. Não fazer `exists` seguido de insert sem constraint. Exclusão analítica não libera chave antifraude automaticamente. Fim da retenção elimina chave conforme política, mantendo restrição operacional coerente com pesquisa fechada.

Duplicata pessoal detectada em campo pode ser preservada como registro de quarentena para revisão, com `duplicate_of` e sem lançamento de consumo; não recebe segunda reserva de unicidade. Não entra nos agregados. Se a revisão substituir a participação original, a troca da reserva e dos estados ocorre em uma transação, mantendo uma única participação efetiva. Idempotência técnica continua retornando o mesmo recibo, sem criar quarentena adicional.

## Desempenho e resiliência

Carga de referência para homologação: 50 tenants, 100 mil respostas na maior pesquisa, 100 questões, 50 submissões/s por 10 min, 10 exportações simultâneas com fila. São alvos de teste, não capacidade demonstrada. Paginação por cursor, índices de tenant/pesquisa/status/data, agregações incrementais e snapshot consistente. Workers PDF/OCR com concorrência inicial 1 cada; ajustar após medir RAM e CPU.

Timeouts de terceiros não devem perder coleta autenticada já armazenada. Turnstile indisponível bloqueia envio público com mensagem recuperável; mantém o rascunho. Serviço de e-mail indisponível enfileira notificações e não apaga conta. Evento duplicado não duplica consumo nem agregado. Queues com dead-letter e reprocessamento auditado.

## Decisões adiadas

Gateway, provedor de storage, regionamento e biblioteca de gráficos serão selecionados por custo, compatibilidade e privacidade. OCR inicia como experimento M6. Não há endpoint externo de IA necessário ao núcleo. Integrações têm adaptadores para evitar dependência de fornecedor.
