<?php
declare(strict_types=1);
namespace App\Services\Tenancy;

use Illuminate\Database\Connection;
use LogicException;

final class RuntimeDatabaseGuard
{
    public function assertRestricted(Connection $db): void
    {
        if ($db->getDriverName() !== 'pgsql') {
            throw new LogicException('O contexto exige PostgreSQL.');
        }
        $role = $db->selectOne(<<<'SQL'
SELECT r.rolsuper OR r.rolbypassrls
 OR EXISTS (
  SELECT 1 FROM pg_class c JOIN pg_namespace n ON n.oid=c.relnamespace
  WHERE n.nspname=current_schema() AND c.relname IN ('tenants','memberships','projects','audit_events')
  AND pg_has_role(current_user,c.relowner,'MEMBER')
 ) AS unsafe
FROM pg_roles r WHERE r.rolname=current_user
SQL);
        if (!$role || in_array($role->unsafe, [true, 1, '1', 't'], true)) {
            throw new LogicException('Use uma role runtime restrita, sem propriedade das tabelas ou bypass de RLS.');
        }
    }
}
