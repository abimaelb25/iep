<?php
declare(strict_types=1);
// Banco DESCARTÁVEL e administrador que possa CREATE ROLE/SCHEMA. Nunca produção.
$dsn = getenv('IEP_TEST_DSN');
if (!$dsn || getenv('IEP_ALLOW_DATABASE_TESTS') !== 'yes') {
    fwrite(STDERR, "NÃO EXECUTADO: informe IEP_TEST_DSN e IEP_ALLOW_DATABASE_TESTS=yes para banco descartável.\n");
    exit(2);
}
$db = new PDO($dsn, getenv('IEP_TEST_USER') ?: '', getenv('IEP_TEST_PASSWORD') ?: '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$suffix = bin2hex(random_bytes(6));
$schema = 'iep_test_'.$suffix;
$role = 'iep_test_runtime_'.$suffix;
$ids = [
    'a'=>'aaaaaaaa-aaaa-4aaa-8aaa-aaaaaaaaaaaa',
    'b'=>'bbbbbbbb-bbbb-4bbb-8bbb-bbbbbbbbbbbb',
    'ua'=>'11111111-1111-4111-8111-111111111111',
    'ub'=>'22222222-2222-4222-8222-222222222222',
    'ma'=>'33333333-3333-4333-8333-333333333333',
    'mb'=>'44444444-4444-4444-8444-444444444444',
    'pa'=>'55555555-5555-4555-8555-555555555555',
    'pb'=>'66666666-6666-4666-8666-666666666666',
];
$count = 0;
$check = function (bool $ok, string $message) use (&$count): void {
    if (!$ok) throw new RuntimeException($message);
    $count++;
};
$denied = function (Closure $action, string $code) use ($db, $check): void {
    $db->exec('SAVEPOINT negative_case');
    try {
        $action();
        throw new RuntimeException('Operação indevida foi aceita.');
    } catch (PDOException $e) {
        $check($e->getCode() === $code, 'SQLSTATE inesperado: '.$e->getCode());
    } finally {
        $db->exec('ROLLBACK TO SAVEPOINT negative_case');
        $db->exec('RELEASE SAVEPOINT negative_case');
    }
};
$db->beginTransaction();
try {
    $db->exec("CREATE SCHEMA $schema; SET LOCAL search_path TO $schema");
    $db->exec("CREATE ROLE $role NOLOGIN NOSUPERUSER NOBYPASSRLS");
    $db->exec("CREATE TABLE users (id uuid PRIMARY KEY, status text DEFAULT 'active', email_verified_at timestamptz DEFAULT now(), updated_at timestamptz DEFAULT now())");
    $db->exec(file_get_contents(__DIR__.'/../../database/sql/tenant-foundation.sql'));
    $db->exec(file_get_contents(__DIR__.'/../../database/sql/audit-events.sql'));
    // Owner também respeita FORCE RLS. Contexto explícito para cada fixture.
    foreach (['a','b'] as $t) {
        $db->exec("SELECT set_config('app.tenant_id', '{$ids[$t]}', true)");
        $db->exec("INSERT INTO users(id) VALUES ('{$ids['u'.$t]}')");
        $db->exec("INSERT INTO tenants (id,name,slug) VALUES ('{$ids[$t]}','Synthetic $t','$t')");
        $db->exec("INSERT INTO memberships (id,tenant_id,user_id,role) VALUES ('{$ids['m'.$t]}','{$ids[$t]}','{$ids['u'.$t]}','owner')");
        $db->exec("INSERT INTO projects (id,tenant_id,name,created_by) VALUES ('{$ids['p'.$t]}','{$ids[$t]}','Synthetic $t','{$ids['m'.$t]}')");
    }
    $db->exec("GRANT USAGE ON SCHEMA $schema TO $role; GRANT SELECT ON tenants,memberships TO $role; GRANT SELECT,INSERT,UPDATE ON projects TO $role");
    $db->exec("SET LOCAL ROLE $role");
    $db->exec("SELECT set_config('app.tenant_id','',true), set_config('app.user_id','',true)");
    $check((int)$db->query('SELECT count(*) FROM projects')->fetchColumn() === 0, 'Sem contexto vazou projetos');
    $check((int)$db->query('SELECT count(*) FROM memberships')->fetchColumn() === 0, 'Sem contexto vazou membros');
    $db->exec("SELECT set_config('app.user_id','{$ids['ua']}',true)");
    $check((int)$db->query('SELECT count(*) FROM memberships')->fetchColumn() === 1, 'Lookup próprio incorreto');
    $db->exec("SELECT set_config('app.tenant_id','{$ids['a']}',true)");
    $check((int)$db->query('SELECT count(*) FROM projects')->fetchColumn() === 1, 'Tenant A deve ler só um projeto');
    $check($db->query("SELECT id FROM projects WHERE id='{$ids['pb']}'")->fetchColumn() === false, 'Leitura cruzada');
    $check($db->exec("UPDATE projects SET name='attack' WHERE id='{$ids['pb']}'") === 0, 'Alteração cruzada');
    $denied(fn () => $db->exec("INSERT INTO projects (id,tenant_id,name,created_by) VALUES ('77777777-7777-4777-8777-777777777777','{$ids['b']}','attack','{$ids['mb']}')"), '42501');
    $denied(fn () => $db->exec("INSERT INTO projects (id,tenant_id,name,created_by) VALUES ('77777777-7777-4777-8777-777777777777','{$ids['a']}','attack','{$ids['mb']}')"), '23503');
    $denied(fn () => $db->exec("UPDATE memberships SET role='admin' WHERE id='{$ids['ma']}'"), '42501');
    $db->exec("SELECT set_config('app.tenant_id','{$ids['b']}',true),set_config('app.user_id','{$ids['ub']}',true)");
    $check($db->query('SELECT id FROM projects')->fetchColumn() === $ids['pb'], 'Troca de contexto não isolou B');
    $db->rollBack();
    $check(!$db->query("SELECT nullif(current_setting('app.tenant_id',true),'')")->fetchColumn(), 'Contexto persistiu após rollback');
    echo "$count verificações PostgreSQL passaram; fixtures revertidas.\n";
} finally {
    if ($db->inTransaction()) $db->rollBack();
}
