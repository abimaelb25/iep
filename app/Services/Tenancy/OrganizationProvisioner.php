<?php
declare(strict_types=1);
namespace App\Services\Tenancy;

use App\Domain\Tenancy\OrganizationInput;
use App\Domain\Tenancy\Uuid;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Connection;
use Illuminate\Support\Str;
use LogicException;

/** Serviço interno. Nenhuma rota pública até concluir sessão, MFA e limites de criação. */
final class OrganizationProvisioner
{
    public function __construct(private readonly Connection $db) {}

    public function create(string $authenticatedActorId, OrganizationInput $input): array
    {
        $actorId = Uuid::validate($authenticatedActorId);
        (new RuntimeDatabaseGuard)->assertRestricted($this->db);
        if ($this->db->transactionLevel() !== 0) {
            throw new LogicException('Provisionamento requer transação exclusiva.');
        }
        return $this->db->transaction(function () use ($actorId, $input) {
            $this->db->select("SELECT set_config('app.user_id',?,true),set_config('app.tenant_id','',true)", [$actorId]);
            $actor = $this->db->table('users')->where('id', $actorId)->where('status', 'active')
                ->whereNotNull('email_verified_at')->lockForUpdate()->first(['id']);
            if (!$actor) {
                throw new AuthorizationException('Uma conta ativa com e-mail verificado é necessária.');
            }
            $tenantId = (string) Str::uuid();
            $membershipId = (string) Str::uuid();
            $this->db->select("SELECT set_config('app.tenant_id',?,true)", [$tenantId]);
            $this->db->table('tenants')->insert([
                'id' => $tenantId, 'name' => $input->name, 'slug' => $input->slug,
                'status' => 'active', 'timezone' => 'America/Bahia',
            ]);
            $this->db->table('memberships')->insert([
                'id' => $membershipId, 'tenant_id' => $tenantId, 'user_id' => $actorId,
                'role' => 'owner', 'status' => 'active',
            ]);
            $this->db->table('audit_events')->insert([
                'id' => (string) Str::uuid(), 'tenant_id' => $tenantId,
                'actor_membership_id' => $membershipId, 'action' => 'organization.created',
                'resource_type' => 'tenant', 'resource_id' => $tenantId,
                'redacted_diff' => '{}',
            ]);
            return ['id' => $tenantId, 'name' => $input->name, 'slug' => $input->slug];
        });
    }
}
