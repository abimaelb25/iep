CREATE TABLE audit_events (
 id uuid PRIMARY KEY,
 tenant_id uuid NOT NULL REFERENCES tenants(id),
 actor_membership_id uuid NOT NULL,
 action varchar(80) NOT NULL CHECK (action IN ('organization.created','project.created','project.archived','project.restored')),
 resource_type varchar(40) NOT NULL CHECK (resource_type IN ('tenant','project')),
 resource_id uuid NOT NULL,
 redacted_diff jsonb NOT NULL DEFAULT '{}'::jsonb CHECK (jsonb_typeof(redacted_diff) = 'object'),
 occurred_at timestamptz NOT NULL DEFAULT now(),
 UNIQUE (tenant_id,id),
 FOREIGN KEY (tenant_id,actor_membership_id) REFERENCES memberships(tenant_id,id)
);
CREATE INDEX audit_events_tenant_occurred ON audit_events(tenant_id,occurred_at,id);
ALTER TABLE audit_events ENABLE ROW LEVEL SECURITY;
ALTER TABLE audit_events FORCE ROW LEVEL SECURITY;
CREATE POLICY audit_read ON audit_events FOR SELECT
 USING (tenant_id = nullif(current_setting('app.tenant_id',true),'')::uuid);
CREATE POLICY audit_append ON audit_events FOR INSERT
 WITH CHECK (tenant_id = nullif(current_setting('app.tenant_id',true),'')::uuid);
CREATE FUNCTION iep_deny_audit_mutation() RETURNS trigger LANGUAGE plpgsql AS $$
BEGIN
 RAISE EXCEPTION 'Audit events are append-only' USING ERRCODE = '42501';
END;
$$;
CREATE TRIGGER audit_no_mutation BEFORE UPDATE OR DELETE ON audit_events
 FOR EACH ROW EXECUTE FUNCTION iep_deny_audit_mutation();
