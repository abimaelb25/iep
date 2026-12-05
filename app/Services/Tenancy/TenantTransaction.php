<?php

namespace App\Services\Tenancy;

use App\Domain\Tenancy\Role;
use App\Domain\Tenancy\Uuid;
use Closure;
use Illuminate\Database\Connection;
use Illuminate\Auth\Access\AuthorizationException;
use LogicException;

/** Serviço interno. actorId deve vir da sessão autenticada, nunca do payload. */
final class TenantTransaction
{
    public function __construct(private readonly Connection $db) {}

    public function run(string $actorId, string $tenantId, Closure $operation): mixed
    {
        $actorId = Uuid::validate($actorId);
        $tenantId = Uuid::validate($tenantId);
        (new RuntimeDatabaseGuard)->assertRestricted($this->db);
        if ($this->db->getDriverName() !== 'pgsql' || $this->db->transactionLevel() !== 0) {
            throw new LogicException('Contexto exige PostgreSQL e transação exclusiva.');
        }
        return $this->db->transaction(function () use ($actorId, $tenantId, $operation) {
            $this->db->select("SELECT set_config('app.user_id', ?, true), set_config('app.tenant_id', '', true)", [$actorId]);
            $actor = $this->db->table('users')->where('id', $actorId)->where('status', 'active')
                ->whereNotNull('email_verified_at')->lockForUpdate()->first(['id']);
            if (!$actor) {
                throw new AuthorizationException('Conta indisponível.');
            }
            $member = $this->db->table('memberships')->where('user_id', $actorId)
                ->where('tenant_id', $tenantId)->where('status', 'active')->first();
            if (!$member) {
                throw new AuthorizationException('Organização indisponível.');
            }
            $this->db->select("SELECT set_config('app.tenant_id', ?, true)", [$tenantId]);
            // Revalidar sob lock após resolver o contexto: revogação concorrente não passa.
            $member = $this->db->table('memberships')->where('id', $member->id)
                ->where('user_id', $actorId)->where('tenant_id', $tenantId)
                ->where('status', 'active')->lockForUpdate()->first();
            if (!$member) {
                throw new AuthorizationException('Organização indisponível.');
            }
            $tenant = $this->db->table('tenants')->where('id', $tenantId)
                ->where('status', 'active')->lockForUpdate()->first();
            if (!$tenant) {
                throw new AuthorizationException('Organização indisponível.');
            }
            return $operation(Role::from($member->role), $this->db);
        });
    }
}
