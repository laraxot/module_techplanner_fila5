<?php

declare(strict_types=1);

namespace Modules\TechPlanner\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\TechPlanner\Models\Policies\TechPlannerBasePolicy;
use Modules\User\Models\Role;

/**
 * Ruoli del pannello TechPlanner, idempotente.
 *
 * Senza questi ruoli la default-deny di TechPlannerBasePolicy lascia passare
 * solo super-admin: census 2026-12-27, nessun seeder di produzione li creava
 * (solo docs/manuals/seed-demo.php). Prototipo: Modules\User RoleSeeder
 * (Role::firstOrCreate, guard web). Non assegna ruoli a nessun utente:
 * l'assegnazione resta una decisione del titolare.
 */
final class TechPlannerRoleSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([TechPlannerBasePolicy::ROLE_ADMIN, TechPlannerBasePolicy::ROLE_OPERATOR] as $name) {
            Role::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
        }
    }
}
