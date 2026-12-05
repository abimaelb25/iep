# API_CONTRACTS — contrato v1

Base `/api/v1`. JSON UTF-8; timestamps ISO 8601 UTC; UUID; enums em inglês, mensagens pt-BR. API interna do mesmo domínio usa sessão+CSRF. API externa M6 usa token opaco com hash no banco, escopos e expiração; token nunca no localStorage. Contexto `/tenants/{tenant}` sempre confrontado com membership ativa. Recurso de outro tenant retorna 404 uniforme.

## Convenções

Listas: `{"data":[],"meta":{"next_cursor":null,"limit":25}}`, limite máximo 100. Erro: `{"error":{"code":"VALIDATION_FAILED","message":"Revise os campos indicados.","fields":{"answers.q1":"Obrigatório"},"request_id":"uuid"}}`. Não retornar stack/SQL/CPF. Códigos: 400 malformado, 401 login, 403 sem capacidade, 404 invisível, 409 conflito/duplicidade, 410 encerrado/expirado, 413 limite, 422 validação, 429 taxa (`Retry-After`), 503 indisponível.

Mutações de criação sensíveis aceitam `Idempotency-Key`; mesma chave e corpo retornam resultado original. Corpo diferente dá `IDEMPOTENCY_CONFLICT`. Draft usa `ETag` e `If-Match`; revisão antiga dá 409 `REVISION_CONFLICT`. Paginação e filtros allowlist; nunca aceitar ordenação/SQL livre. Limites numéricos são propostos, ajustáveis e testados.

## Identidade e organização

| Método e rota | Entrada / saída | Regra |
|---|---|---|
| POST /auth/register | name,email,password,turnstile_token → 202 genérico | E-mail único, senha forte, rate limit, confirmação própria de termos |
| POST /auth/login | email,password,turnstile_token → 200 challenge_required | Não concede acesso a dados antes do MFA |
| POST /auth/mfa/challenge | challenge_id,otp ou recovery_code → 204 | Desafio TTL 5 min, 5 tentativas, replay bloqueado |
| POST /auth/mfa/enroll | senha recente → segredo/QR de matrícula | Só sessão autenticada; resposta no-store |
| POST /auth/mfa/confirm | otp → códigos de recuperação uma vez | Ativa fator após prova; códigos armazenados em hash |
| POST /auth/password/forgot | email,turnstile_token → 202 | Resposta não revela cadastro |
| POST /auth/password/reset | token,password → 204 | Uso único, revogar sessões |
| POST /auth/logout | vazio → 204 | Revoga sessão e limpa cache autorizado |
| GET /me | perfil e vínculos próprios → 200 | Sem resposta de pesquisa |
| POST /tenants | name → 201 tenant | Usuário verificado, MFA, limite de criação |
| GET /tenants/{t}/members | cursor → membros | members.read |
| POST /tenants/{t}/invitations | email,role,survey_ids → 201 | members.invite, não elevar acima do ator |
| POST /invitations/accept | token → 204 | E-mail verificado coincidente, MFA, uso único |
| DELETE /tenants/{t}/members/{id} | motivo → 204 | Revoga vínculos/pacotes; protege owner |

E-mail verificado por URL assinada e expirada; GET mostra confirmação, POST efetiva para evitar consumo por scanners. Troca de e-mail, remoção de MFA e transferência de owner exigem reautenticação recente e aviso.

## Conteúdo e publicação

| Método e rota dentro de /tenants/{t} | Entrada / saída | Capacidade |
|---|---|---|
| GET/POST /projects | filtro ou name → 200/201 | projects.read/write |
| GET/POST /folders | project_id,parent_id,name → 200/201 | surveys.read/write |
| PATCH /folders/{id} | parent_id,name → 200 | Sem ciclos, tenant fixo |
| GET/POST /surveys | filtros ou title,kind,folder_id → 200/201 | surveys.read/write |
| GET /surveys/{s}/draft | JSON+ETag → 200 | surveys.write |
| PUT /surveys/{s}/draft | schema,methodology,revision → 200+ETag | If-Match obrigatório |
| POST /surveys/{s}/validate | schema → 200 issues | Não publica |
| POST /surveys/{s}/publish | expected_revision,channel_settings → 201 version | surveys.publish, MFA recente |
| POST /surveys/{s}/pause | reason → 204 | surveys.publish |
| POST /surveys/{s}/close | reason,offline_grace_until → 204 | Guardar janela; motivo auditado |
| POST /surveys/{s}/assignments | member_id,version_id,target,valid_until → 201 | field.manage |
| GET /assignments/mine | lista e estado → 200 | field.collect |
| GET /assignments/{id}/package | schema,hash,lease,signature → 200 | Membro atribuído, device ativo |

Exemplo de draft:

```json
{"revision":3,"title":"Satisfação no atendimento","questions":[{"key":"q1","type":"single_choice","label":"Como avalia o atendimento?","required":true,"options":[{"key":"good","label":"Bom"},{"key":"bad","label":"Ruim"}]}],"rules":[],"methodology":{"sampling":"convenience","mode":"CAWI"}}
```

## Coleta pública e autenticada

`GET /public/surveys/{token}` retorna somente título, versão pública, perguntas, janela, aviso, política mínima e nonce da sessão de resposta; nunca tenant interno, cofre, membros ou resultados. Token é aleatório (≥128 bits) e armazenado como hash. `POST /public/surveys/{token}/submissions` usa nonce, cookie de sessão pública, origem esperada, Turnstile validado no servidor e Idempotency-Key. Não exige login da equipe.

```json
{"client_submission_id":"018f0000-0000-4000-8000-000000000001","version_id":"018f0000-0000-4000-8000-000000000002","answers":{"q1":{"value":"good"}},"notice_version":"privacy-1","consents":[],"dedup":{"cpf":null,"invite_token":null},"turnstile_token":"TOKEN_TEMPORARIO"}
```

201: `{"data":{"receipt":"opaque","state":"submitted","received_at":"2026-11-16T13:00:00Z"}}`. Reenvio idempotente retorna 200 com mesmo recibo. Duplicidade de critério retorna 409 `PARTICIPATION_NOT_ALLOWED` sem revelar CPF cadastrado ou dados da primeira resposta. O retorno público nunca disponibiliza busca de CPF ou listagem de respondentes.

`POST /tenants/{t}/field/sync` requer membro ativo, device_id registrado e lease. Máximo 50 entrevistas ou 2 MiB de JSON por lote, o menor limite; mídias sobem separadamente. Validação de autorização precede acesso a recibos antigos.

```json
{"batch_id":"018f0000-0000-4000-8000-000000000003","device_id":"018f0000-0000-4000-8000-000000000004","package_id":"018f0000-0000-4000-8000-000000000005","items":[{"client_submission_id":"018f0000-0000-4000-8000-000000000006","version_id":"018f0000-0000-4000-8000-000000000002","started_at_client":"2026-11-16T12:00:00Z","answers":{"q1":{"value":"good"}},"asset_ids":[]}]}
```

200: `{"data":{"batch_id":"…","items":[{"client_submission_id":"…","status":"accepted_transport","receipt":"…"}]}}`. Cada item tem transação independente e estado `accepted_transport`, `duplicate_replay`, `needs_review`, `rejected_validation` ou `retryable`. `accepted_transport` significa persistência, não aprovação analítica. Erros do envelope dão 4xx sem processar itens. Itens malsucedidos são reenviados com nova batch_id e mesmo client_submission_id; corpo modificado após recibo gera conflito e revisão separada.

## Qualidade, análise e arquivos

| Método/rota dentro de /tenants/{t} | Contrato | Regra |
|---|---|---|
| GET /surveys/{s}/submissions | status,dates,cursor → linhas redigidas | responses.read e escopo |
| POST /submissions/{id}/reviews | expected_revision,decision,reason_code,corrections → 201 | quality.review; nunca editar original |
| POST /surveys/{s}/snapshots | filters,version_map,weight_spec → 202 job | analytics.read; valida base e dimensões |
| GET /snapshots/{id} | agregados,base,revision → 200 | Sem PII; supressão aplicada |
| POST /reports | snapshot_id,format,template_version → 202 job | exports.aggregate ou exports.identified |
| GET /reports/{id} | status,error_code,expires_at → 200 | Solicitante/escopo vigente |
| GET /reports/{id}/download | stream privado → 200 | Reautorizar, no-store, expiração |
| POST /report-shares | snapshot_id,audience,expires_at → 201 | reports.share, MFA e confirmação na UI |
| DELETE /report-shares/{id} | vazio → 204 | Revogação imediata |
| POST /assets/uploads | mime,bytes,sha256,purpose → 201 upload_id | Allowlist, quota, objeto temporário privado |
| POST /assets/{id}/complete | hash → 202 scan | Só anexo clean pode ser finalizado |
| POST /imports | asset_id,target,mapping,dry_run → 202 | import.write; relatório por linha |
| POST /privacy-requests | type,subject_ref → 202 | privacy.manage; titular validado |

Relatórios identificados nunca por link público permanente. Limites iniciais: arquivo 10 MiB, foto 5 MiB, 10 arquivos por resposta; áudio futuro 20 MiB e limite de duração. Proteção de CSV contra fórmulas; MIME real conferido.

## Cobrança e integrações

`GET /tenants/{t}/usage` e `/subscription`: owner/billing. `POST /billing/checkout`: plano versionado → URL do gateway, sem cartão no servidor. `POST /webhooks/billing/{provider}` verifica assinatura sobre corpo bruto, evento único e concilia tenant a partir de referência local; nunca confiar no tenant recebido. Responder 2xx após persistência segura, processar em fila. Estados fora de ordem reconciliados por consulta autenticada ao gateway.

Webhooks de pesquisa M6 enviam event_id, type, timestamp e recurso mínimo; HMAC SHA-256 com timestamp e segredo por integração, janela de replay de 5 minutos e retries até 24h. Bloquear destinos privados/loopback/metadata e revalidar DNS para mitigar SSRF.

## Limitação desta entrega

Este é contrato normativo de planejamento, não servidor implementado nem OpenAPI validada. TASKS exige gerar OpenAPI e testes de contrato antes de integrar o frontend de cada módulo. Todos os endpoints devem usar os mesmos enums e regras de SPEC.
