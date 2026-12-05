// PostgreSQL embarcado: prova SQL/RLS, NÃO prova concorrência nem integração PDO.
import { PGlite } from '../../.local-tools/node_modules/@electric-sql/pglite/dist/index.js';
import { readFile } from 'node:fs/promises';
import assert from 'node:assert/strict';
const db = await PGlite.create();
let checks = 0;
const check = (actual, expected, name) => { assert.deepEqual(actual, expected, name); checks++; console.log('OK ' + name); };
const rows = async sql => (await db.query(sql)).rows;
async function denied(sql, code, name) {
 await db.exec('SAVEPOINT negative_case');
 try { await db.exec(sql); assert.fail(name + ' foi permitido'); }
 catch (e) { check(e.code, code, name); }
 finally { await db.exec('ROLLBACK TO SAVEPOINT negative_case; RELEASE SAVEPOINT negative_case'); }
}
const a='aaaaaaaa-aaaa-4aaa-8aaa-aaaaaaaaaaaa', b='bbbbbbbb-bbbb-4bbb-8bbb-bbbbbbbbbbbb';
const ua='11111111-1111-4111-8111-111111111111', ub='22222222-2222-4222-8222-222222222222';
const ma='33333333-3333-4333-8333-333333333333', mb='44444444-4444-4444-8444-444444444444';
const pa='55555555-5555-4555-8555-555555555555', pb='66666666-6666-4666-8666-666666666666';
try {
 await db.exec("BEGIN; CREATE TABLE users(id uuid PRIMARY KEY, status text DEFAULT 'active', email_verified_at timestamptz DEFAULT now(), updated_at timestamptz DEFAULT now())");
 await db.exec(await readFile(new URL('../../database/sql/tenant-foundation.sql',import.meta.url),'utf8'));
 await db.exec(await readFile(new URL('../../database/sql/audit-events.sql',import.meta.url),'utf8'));
 for(const [t,u,m,p,slug] of [[a,ua,ma,pa,'a'],[b,ub,mb,pb,'b']]) {
  await db.query("SELECT set_config('app.tenant_id',$1,true)",[t]);
  await db.query('INSERT INTO users(id) VALUES ($1)',[u]);
  await db.query('INSERT INTO tenants(id,name,slug) VALUES($1,$2,$3)',[t,'Synthetic '+slug,slug]);
  await db.query("INSERT INTO memberships(id,tenant_id,user_id,role) VALUES($1,$2,$3,'owner')",[m,t,u]);
  await db.query('INSERT INTO projects(id,tenant_id,name,created_by) VALUES($1,$2,$3,$4)',[p,t,'Synthetic '+slug,m]);
 }
 await db.exec('CREATE ROLE iep_runtime NOLOGIN NOSUPERUSER NOBYPASSRLS');
 await db.exec(await readFile(new URL('../../database/sql/runtime-grants.sql',import.meta.url),'utf8'));
 await db.exec("SET LOCAL ROLE iep_runtime; SELECT set_config('app.tenant_id','',true),set_config('app.user_id','',true)");
 check(await rows('SELECT id FROM projects'),[],'Sem contexto não lê projetos');
 check(await rows('SELECT id FROM memberships'),[],'Sem contexto não lê membros');
 await db.query("SELECT set_config('app.user_id',$1,true)",[ua]);
 check(await rows('SELECT id FROM memberships'),[{id:ma}],'Só resolve vínculo próprio');
 await db.query("SELECT set_config('app.tenant_id',$1,true)",[a]);
 check(await rows('SELECT id FROM projects'),[{id:pa}],'Tenant A lê apenas A');
 check(await rows("SELECT id FROM users WHERE id='"+ua+"' AND status='active' AND email_verified_at IS NOT NULL FOR UPDATE"),[{id:ua}],'Lock de conta com grants reais');
 check(await rows("SELECT id FROM memberships WHERE status='active' FOR UPDATE"),[{id:ma}],'Lock de vínculo com grants reais');
 check(await rows("SELECT id FROM tenants WHERE status='active' FOR UPDATE"),[{id:a}],'Lock de tenant com grants reais');
 check(await rows("SELECT id FROM projects WHERE id='"+pb+"'"),[],'ID de B não é legível');
 check((await db.query("UPDATE projects SET name='attack' WHERE id=$1 RETURNING id",[pb])).rows,[],'Update de B não afeta registros');
 await denied("INSERT INTO projects(id,tenant_id,name,created_by) VALUES('77777777-7777-4777-8777-777777777777','"+b+"','attack','"+mb+"')",'42501','Insert cruzado negado por RLS');
 await denied("INSERT INTO projects(id,tenant_id,name,created_by) VALUES('77777777-7777-4777-8777-777777777777','"+a+"','attack','"+mb+"')",'23503','FK composta nega membro de B');
 await denied("UPDATE memberships SET role='admin' WHERE id='"+ma+"'",'42501','Runtime não eleva papel');
 const auditId='88888888-8888-4888-8888-888888888888';
 await db.query("INSERT INTO audit_events(id,tenant_id,actor_membership_id,action,resource_type,resource_id) VALUES($1,$2,$3,'project.created','project',$4)",[auditId,a,ma,pa]);
 check(await rows('SELECT id FROM audit_events'),[{id:auditId}],'Auditoria acessível no tenant correto');
 await denied("UPDATE audit_events SET redacted_diff='{}' WHERE id='"+auditId+"'",'42501','Runtime não reescreve auditoria');
 await denied("DELETE FROM audit_events WHERE id='"+auditId+"'",'42501','Runtime não apaga auditoria');
 await denied("INSERT INTO audit_events(id,tenant_id,actor_membership_id,action,resource_type,resource_id) VALUES('99999999-9999-4999-8999-999999999999','"+a+"','"+mb+"','project.created','project','"+pa+"')",'23503','Auditoria rejeita ator de outra organização');
 await db.exec("SAVEPOINT switch_tenant");
 await db.query("SELECT set_config('app.tenant_id',$1,true),set_config('app.user_id',$2,true)",[b,ub]);
 check(await rows('SELECT id FROM projects'),[{id:pb}],'Troca de tenant isola B');
 check(await rows('SELECT id FROM audit_events'),[],'Tenant B não lê auditoria de A');
 await db.exec('ROLLBACK TO SAVEPOINT switch_tenant; RELEASE SAVEPOINT switch_tenant');
 check(await rows('SELECT id FROM projects'),[{id:pa}],'Rollback restaura contexto de A');
 await denied("INSERT INTO memberships(id,tenant_id,user_id,role) VALUES('99999999-9999-4999-8999-999999999999','"+a+"','"+ub+"','owner')",'23505','Segundo owner ativo não é aceito');
 await db.exec('RESET ROLE');
 await denied("DELETE FROM audit_events WHERE id='"+auditId+"'",'42501','Trigger impede apagar auditoria mesmo com owner');
 await db.exec('ROLLBACK');
 check((await rows("SELECT nullif(current_setting('app.tenant_id',true),'') AS tenant"))[0].tenant,null,'Fim da transação limpa contexto');
 console.log(checks+' verificações PostgreSQL embarcado aprovadas.');
} finally { await db.close(); }
