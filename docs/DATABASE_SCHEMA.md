# DATABASE_SCHEMA — modelo lógico e restrições

PostgreSQL. UUIDs como PK; datas `timestamptz` em UTC, apresentação America/Bahia por padrão; dinheiro em centavos inteiros; números de pesquisa em `numeric`, sem float para valores exatos. Textos UTF-8. `tenant_id` é obrigatório nas tabelas de negócio. Toda tabela de tenant tem `UNIQUE(tenant_id,id)` e FK composta para pais. Tabelas operacionais incluem created_at/updated_at; registros imutáveis dispensam updated_at ou proíbem alterações.

## Identidade e governança

| Tabela | Campos essenciais | Constraints e observações |
|---|---|---|
| users (global) | id, email_normalized, password_hash, verified_at, status | email único; sem papel global de negócio |
| mfa_factors (global) | id, user_id, type, secret_encrypted, confirmed_at | Segredo cifrado; um TOTP ativo por usuário |
| recovery_codes (global) | id, user_id, code_hash, used_at | Uso único atômico; nunca texto simples |
| sessions (global) | id_hash, user_id, mfa_at, expires_at, revoked_at | Hash de identificador e TTL; não guardar resposta pessoal |
| tenants | id, name, slug, status, timezone, retention_policy_id | slug único; criação atômica com vínculo owner |
| memberships | tenant_id, id, user_id, role, status, authz_version | UNIQUE(tenant_id,user_id); um owner ativo por tenant no núcleo |
| teams | tenant_id, id, parent_id, name | Pai no mesmo tenant, sem ciclos, profundidade ≤ 5 |
| team_members | tenant_id, id, team_id, membership_id | Par único |
| invitations | tenant_id, id, email, role, scope_json, token_hash, expires_at, consumed_at | Token hash único, validade 7 dias proposta |
| devices | tenant_id, id, membership_id, public_key, revoked_at, last_seen_at | Identidade individual; sem senha de dispositivo compartilhada |
| audit_events | tenant_id, id, actor_id, action, resource_type, resource_id, request_id, redacted_diff, occurred_at | Append-only, sem texto livre sensível |
| privacy_requests | tenant_id, id, type, subject_lookup_encrypted, status, due_at, completed_at | Verificação de titular e histórico; acesso restrito |
| retention_policies | tenant_id, id, response_days, media_days, raw_ip_days, audit_days, legal_hold | Parâmetros documentados; não apagar sob hold válido |

## Pesquisas e editor

| Tabela | Campos essenciais | Constraints |
|---|---|---|
| projects | tenant_id, id, name, client_label, archived_at | Rótulo do cliente não cria acesso automático |
| folders | tenant_id, id, project_id, parent_id, name, deleted_at | Proibir ciclos/movimento entre tenants |
| surveys | tenant_id, id, project_id, folder_id, title, kind, methodology_json, state, current_version_id, dataset_revision | Estado enum; current_version pertence à pesquisa |
| survey_drafts | tenant_id, id, survey_id, revision, schema_json | Um rascunho corrente; revisão otimista |
| survey_versions | tenant_id, id, survey_id, version_no, schema_json, schema_hash, published_at, retired_at | UNIQUE(tenant_id,survey_id,version_no); imutável |
| questions | tenant_id, id, survey_version_id, stable_key, section_key, type, position, config_json | UNIQUE(tenant_id,survey_version_id,stable_key); também UNIQUE(tenant_id,survey_version_id,id) |
| question_options | tenant_id, id, survey_version_id, question_id, stable_key, label, score, exclusive | FK à pergunta na mesma versão; chave única por pergunta |
| channels | tenant_id, id, survey_id, kind, public_token_hash, policy_json, opens_at, closes_at, status | Token opaco único; `kind=public/field/cati/invitation` |
| survey_grants | tenant_id, id, survey_id, membership_id, capabilities_json | UNIQUE(tenant_id,survey_id,membership_id) |
| assignments | tenant_id, id, survey_id, version_id, membership_id, target, area_json, valid_until, revoked_at | Versão e membro do tenant; metas não são permissão global |
| quota_cells | tenant_id, id, survey_id, key, criteria_json, target, accepted_count, reserved_count | Chave única; contadores reconciliáveis |
| respondent_invites | tenant_id, id, survey_id, token_hash, contact_encrypted, expires_at, used_submission_id | Token único; vínculo de uso único |
| auxiliary_tables | tenant_id, id, name, version, schema_json | Snapshot por versão publicada |
| auxiliary_rows | tenant_id, id, table_id, row_key, values_json | UNIQUE(tenant_id,table_id,row_key) |
| templates | tenant_id, id, name, kind, schema_json, methodology_json | Modelos de tenant; catálogo global em tabela separada curada |

## Respostas e offline

| Tabela | Campos essenciais | Constraints |
|---|---|---|
| submissions | tenant_id, id, survey_id, version_id, channel_id, collector_id, device_id, client_submission_id, state, duplicate_of, received_at, started_at_client, finished_at_client, useful_ms, body_hash | UNIQUE(tenant_id,survey_id,client_submission_id); UNIQUE(tenant_id,id,version_id); duplicate_of com FK no mesmo tenant/pesquisa |
| answers | tenant_id, id, submission_id, version_id, question_id, value_json, missing_reason | UNIQUE(tenant_id,submission_id,question_id); FKs compostas incluem version_id para resposta e pergunta |
| dedup_keys | tenant_id, id, survey_id, kind, digest, key_version, submission_id, expires_at | UNIQUE(tenant_id,survey_id,kind,key_version,digest) |
| submission_identity | tenant_id, id, submission_id, cpf_encrypted_nullable, ip_encrypted_nullable, consent_version, legal_basis_ref | Cofre separado, acesso mínimo; por padrão não guardar CPF bruto |
| consent_events | tenant_id, id, submission_id, notice_version, purpose, decision, occurred_at | Evento de ciência/consentimento conforme base; não presumir consentimento universal |
| response_reviews | tenant_id, id, submission_id, reviewer_id, decision, reason_code, revision, corrected_answers_json, occurred_at | Histórico imutável; não sobrescrever original |
| assets | tenant_id, id, owner_type, owner_id, object_key, mime, bytes, sha256, scan_state, retention_until | Chave privada; validar owner por tipo; FK polimórfica exige serviço/teste |
| offline_packages | tenant_id, id, assignment_id, version_id, device_id, schema_hash, issued_at, expires_at, signature | Pacote autenticado e com lease; nunca segredo HMAC do servidor |
| sync_batches | tenant_id, id, device_id, batch_key, payload_hash, result_json, created_at | UNIQUE(tenant_id,device_id,batch_key); recibos sem respostas completas |
| sync_items | tenant_id, id, batch_id, client_submission_id, submission_id, status, error_code | UNIQUE(tenant_id,batch_id,client_submission_id) |
| idempotency_records | tenant_id, id, principal_key, route_key, key, payload_hash, response_json, expires_at | UNIQUE(tenant_id,principal_key,route_key,key); 7 dias; unicidade permanente da submission preservada |

O corpo canônico exclui token Turnstile, segredo de sessão e timestamps de transporte; inclui versão, respostas, consentimento e IDs de anexos. HMAC CPF/IP: segredo exclusivo por pesquisa, protegido por chave mestra; digest nunca é hash simples de CPF. Rotação da chave mestra reembrulha segredos de pesquisa sem mudar digest. Se o segredo de pesquisa mudar por incidente, usar migração/consulta de todas as versões ainda ativas e impedir publicar modo estrito até concluir reconciliação; não permitir janela de duplicação.

## Análise, relatórios e monetização

| Tabela | Campos essenciais | Constraints |
|---|---|---|
| analytics_snapshots | tenant_id, id, survey_id, dataset_revision, filters_json, methodology_json, aggregates_json, version_map_json, created_at | Imutável; sem identificadores individuais |
| report_jobs | tenant_id, id, snapshot_id, requested_by, format, template_version, status, asset_id, error_code | Snapshot do mesmo tenant; autorização reavaliada |
| report_shares | tenant_id, id, snapshot_id, token_hash, audience, expires_at, revoked_at | Token hash; público somente após confirmação própria do produtor |
| plans (global) | id, code, entitlements_json, price_cents, version, active | Preços versionados, não editar contrato retroativamente |
| subscriptions | tenant_id, id, plan_id, provider_ref, status, period_start, period_end | Fonte local reconciliada com gateway |
| usage_ledger | tenant_id, id, event_key, unit, delta, source_type, source_id, occurred_at | UNIQUE(tenant_id,event_key); append-only; reversão por lançamento compensatório |
| payments | tenant_id, id, provider, external_id, amount_cents, currency, status | UNIQUE(provider,external_id), sem PAN/CVV |
| webhook_receipts (global operacional) | id, provider, event_id, payload_hash, processing_state, received_at | UNIQUE(provider,event_id); payload mínimo/cifrado quando necessário |
| outbox_events | tenant_id, id, event_type, aggregate_id, payload_minimal, published_at, attempts | Mesmo commit da entidade; consumidor guarda event_id |
| import_jobs | tenant_id, id, asset_id, mapping_json, version_id, state, error_asset_id | Origem identificada; staging antes de importação |
| ocr_jobs | tenant_id, id, asset_id, mode, model_version, state, reviewed_by | Nenhuma aceitação automática de baixa confiança |

## DDL ilustrativo obrigatório nas migrations

```sql
ALTER TABLE submissions ADD CONSTRAINT submissions_scope UNIQUE (tenant_id, id, version_id);
ALTER TABLE questions ADD CONSTRAINT questions_scope UNIQUE (tenant_id, survey_version_id, id);
ALTER TABLE answers ADD CONSTRAINT answer_submission_fk
  FOREIGN KEY (tenant_id, submission_id, version_id)
  REFERENCES submissions (tenant_id, id, version_id);
ALTER TABLE answers ADD CONSTRAINT answer_question_fk
  FOREIGN KEY (tenant_id, version_id, question_id)
  REFERENCES questions (tenant_id, survey_version_id, id);

ALTER TABLE submissions ENABLE ROW LEVEL SECURITY;
ALTER TABLE submissions FORCE ROW LEVEL SECURITY;
CREATE POLICY tenant_isolation ON submissions
USING (tenant_id = nullif(current_setting('app.tenant_id', true), '')::uuid)
WITH CHECK (tenant_id = nullif(current_setting('app.tenant_id', true), '')::uuid);
```

Exemplo não substitui migrations completas. Aplicar a todas as tabelas de tenant e testar catálogo. Índices principais: submissions(tenant_id,survey_id,state,received_at,id), answers(tenant_id,question_id,submission_id), audit_events(tenant_id,occurred_at,id), assets(tenant_id,owner_type,owner_id), report_jobs(tenant_id,status,created_at). GIN em JSON só mediante consulta demonstrada. Inicialmente sem particionamento; evitar prejudicar unicidade de deduplicação.

## Exclusão e consistência

Soft delete para organização de trabalho; respostas originais não são apagadas por edição. Eliminação por privacidade é fluxo distinto, com tombstone, remoção de cofre/anexos e revisão de derivados. Backup tem expiração e lista de eliminações reaplicada após restore. Snapshots que permitam reidentificação também são revogados/removidos. Usuário removido de um tenant mantém conta e outros vínculos. Transferência de proprietário ocorre em transação; proibir remoção do último proprietário.
