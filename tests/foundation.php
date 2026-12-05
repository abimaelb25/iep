<?php
declare(strict_types=1);
require __DIR__.'/../app/Domain/Tenancy/Role.php';
require __DIR__.'/../app/Domain/Tenancy/Uuid.php';
require __DIR__.'/../app/Domain/Tenancy/OrganizationInput.php';
use App\Domain\Tenancy\Role;
use App\Domain\Tenancy\Uuid;
use App\Domain\Tenancy\OrganizationInput;
$count = 0;
$check = function (bool $ok, string $message) use (&$count): void {
    if (!$ok) { throw new RuntimeException($message); }
    $count++;
};
foreach (Role::cases() as $role) {
    $check($role->canCreateProject() === in_array($role->value, ['owner','admin','manager'], true), 'Permissão incorreta: '.$role->value);
}
$check(Uuid::validate('AAAAAAAA-AAAA-4AAA-8AAA-AAAAAAAAAAAA') === 'aaaaaaaa-aaaa-4aaa-8aaa-aaaaaaaaaaaa', 'Normalização');
foreach (['', '1', '../../tenant', 'aaaaaaaa-aaaa-4aaa-8aaa-aaaaaaaaaaaa OR 1=1', "aaaaaaaa-aaaa-4aaa-8aaa-aaaaaaaaaaaa\n"] as $invalid) {
    try { Uuid::validate($invalid); throw new RuntimeException('UUID inválido aceito'); }
    catch (InvalidArgumentException) { $count++; }
}
$input = new OrganizationInput(' Instituto de teste ', 'TESTE-IEP');
$check($input->name === 'Instituto de teste' && $input->slug === 'teste-iep', 'Normalização da organização');
foreach ([['', 'teste'], [str_repeat('á',161),'teste'], ["Nome\nindevido",'teste'], ['Nome','ab'], ['Nome','../teste'], ['Nome','teste--iep'], ['Nome','teste_iep']] as [$name,$slug]) {
    try { new OrganizationInput($name,$slug); throw new RuntimeException('Organização inválida aceita'); }
    catch (InvalidArgumentException) { $count++; }
}
echo "$count verificações de domínio passaram. Não comprova RLS ou execução Laravel.\n";
