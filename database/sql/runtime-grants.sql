-- Executar em banco exclusivo, por administrador, após TODAS as migrations.
-- Criar iep_runtime com senha fora deste arquivo e sem herdar role de migração.
ALTER ROLE iep_runtime NOSUPERUSER NOBYPASSRLS NOCREATEDB NOCREATEROLE NOREPLICATION;
REVOKE CREATE ON SCHEMA public FROM PUBLIC;
GRANT USAGE ON SCHEMA public TO iep_runtime;
GRANT SELECT (id,status,email_verified_at), UPDATE (updated_at) ON users TO iep_runtime;
GRANT SELECT, INSERT ON tenants, memberships TO iep_runtime;
-- SELECT FOR UPDATE exige UPDATE de pelo menos uma coluna; role/status não são concedidos.
GRANT UPDATE (authz_version) ON memberships TO iep_runtime;
GRANT UPDATE (updated_at) ON tenants TO iep_runtime;
GRANT SELECT, INSERT, UPDATE ON projects TO iep_runtime;
GRANT SELECT, INSERT ON audit_events TO iep_runtime;
-- Contexto vem de sessão verificada. Nenhum endpoint de negócio está ativo neste incremento.
