<?php
declare(strict_types=1);
namespace App\Services\Research;

use App\Domain\Tenancy\Role;
use App\Services\Tenancy\TenantTransaction;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Connection;
use Illuminate\Support\Str;
use InvalidArgumentException;

/** Serviço interno; autorização de sessão/MFA pertence ao futuro boundary HTTP. */
final class ProjectService
{
    public function __construct(private readonly TenantTransaction $tenancy) {}

    public function create(string $actorId, string $tenantId, string $name): array
    {
        $name = trim($name);
        if ($name === '' || mb_strlen($name) > 160 || preg_match('/[\x00-\x1f\x7f]/u', $name)) {
            throw new InvalidArgumentException('Informe um nome de projeto com até 160 caracteres.');
        }
        return $this->tenancy->run($actorId, $tenantId, function (Role $role, Connection $db) use ($actorId, $tenantId, $name) {
            if (!$role->canCreateProject()) {
                throw new AuthorizationException('Seu papel não permite criar projetos.');
            }
            $memberId = $db->table('memberships')->where('tenant_id', $tenantId)->where('user_id', $actorId)->value('id');
            $id = (string) Str::uuid();
            $db->table('projects')->insert(['id' => $id, 'tenant_id' => $tenantId, 'name' => $name, 'created_by' => $memberId]);
            $db->table('audit_events')->insert([
                'id' => (string) Str::uuid(), 'tenant_id' => $tenantId, 'actor_membership_id' => $memberId,
                'action' => 'project.created', 'resource_type' => 'project', 'resource_id' => $id,
                // Não copiar título ou texto fornecido pelo usuário para auditoria.
                'redacted_diff' => '{}',
            ]);
            return ['id' => $id, 'name' => $name, 'tenant_id' => $tenantId];
        });
    }
}
