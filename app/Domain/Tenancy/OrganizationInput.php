<?php
declare(strict_types=1);
namespace App\Domain\Tenancy;

use InvalidArgumentException;

final readonly class OrganizationInput
{
    public string $name;
    public string $slug;

    public function __construct(string $name, string $slug)
    {
        $name = trim($name);
        $slug = strtolower(trim($slug));
        if ($name === '' || mb_strlen($name) > 160 || preg_match('/[\x00-\x1f\x7f]/u', $name)) {
            throw new InvalidArgumentException('Informe um nome de até 160 caracteres, sem caracteres de controle.');
        }
        if (!preg_match('/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/', $slug) || strlen($slug) < 3 || strlen($slug) > 100) {
            throw new InvalidArgumentException('O identificador deve ter de 3 a 100 caracteres: letras, números e hífens.');
        }
        $this->name = $name;
        $this->slug = $slug;
    }
}
