CREATE TABLE tenants (
 id uuid PRIMARY KEY, name varchar(160) NOT NULL, slug varchar(100) NOT NULL UNIQUE,
 status varchar(16) NOT NULL DEFAULT 'active' CHECK (status IN ('active','suspended')),
 timezone varchar(80) NOT NULL DEFAULT 'America/Bahia',
 created_at timestamptz NOT NULL DEFAULT now(), updated_at timestamptz NOT NULL DEFAULT now()
);
CREATE TABLE memberships (
 id uuid PRIMARY KEY, tenant_id uuid NOT NULL REFERENCES tenants(id),
 user_id uuid NOT NULL REFERENCES users(id),
 role varchar(20) NOT NULL CHECK (role IN ('owner','admin','manager','supervisor','researcher','analyst','reader','finance')),
 status varchar(16) NOT NULL DEFAULT 'active' CHECK (status IN ('active','revoked')),
 authz_version integer NOT NULL DEFAULT 1 CHECK (authz_version > 0),
 created_at timestamptz NOT NULL DEFAULT now(), updated_at timestamptz NOT NULL DEFAULT now(),
 UNIQUE (tenant_id,id), UNIQUE (tenant_id,user_id)
);
CREATE UNIQUE INDEX memberships_one_active_owner ON memberships(tenant_id) WHERE role = 'owner' AND status = 'active';
CREATE INDEX memberships_user ON memberships(user_id, status);
CREATE TABLE projects (
 id uuid PRIMARY KEY, tenant_id uuid NOT NULL REFERENCES tenants(id),
 name varchar(160) NOT NULL CHECK (length(btrim(name)) > 0),
 created_by uuid NOT NULL, client_label varchar(160), archived_at timestamptz,
 created_at timestamptz NOT NULL DEFAULT now(), updated_at timestamptz NOT NULL DEFAULT now(),
 UNIQUE (tenant_id,id),
 FOREIGN KEY (tenant_id,created_by) REFERENCES memberships(tenant_id,id)
);
CREATE INDEX projects_tenant_created ON projects(tenant_id,created_at,id);
ALTER TABLE tenants ENABLE ROW LEVEL SECURITY;
ALTER TABLE tenants FORCE ROW LEVEL SECURITY;
ALTER TABLE memberships ENABLE ROW LEVEL SECURITY;
ALTER TABLE memberships FORCE ROW LEVEL SECURITY;
ALTER TABLE projects ENABLE ROW LEVEL SECURITY;
ALTER TABLE projects FORCE ROW LEVEL SECURITY;
CREATE POLICY tenant_isolation ON tenants
 USING (id = nullif(current_setting('app.tenant_id',true),'')::uuid)
 WITH CHECK (id = nullif(current_setting('app.tenant_id',true),'')::uuid);
-- Resolver apenas os próprios vínculos antes de estabelecer tenant.
CREATE POLICY membership_self_read ON memberships FOR SELECT
 USING (user_id = nullif(current_setting('app.user_id',true),'')::uuid);
CREATE POLICY membership_tenant_isolation ON memberships
 USING (tenant_id = nullif(current_setting('app.tenant_id',true),'')::uuid)
 WITH CHECK (tenant_id = nullif(current_setting('app.tenant_id',true),'')::uuid);
CREATE POLICY project_tenant_isolation ON projects
 USING (tenant_id = nullif(current_setting('app.tenant_id',true),'')::uuid)
 WITH CHECK (tenant_id = nullif(current_setting('app.tenant_id',true),'')::uuid);
