<?php

namespace App\Domain\Tenancy;

enum Role: string
{
    case Owner = 'owner';
    case Admin = 'admin';
    case Manager = 'manager';
    case Supervisor = 'supervisor';
    case Researcher = 'researcher';
    case Analyst = 'analyst';
    case Reader = 'reader';
    case Finance = 'finance';

    // Primeira capacidade. Demais capacidades não estão implementadas.
    public function canCreateProject(): bool
    {
        return in_array($this, [self::Owner, self::Admin, self::Manager], true);
    }
}
