<?php

namespace App\Factory;

use App\Entity\Intervention;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Intervention>
 */
final class InterventionFactory extends PersistentObjectFactory
{
    public static function class(): string
    {
        return Intervention::class;
    }

    protected function defaults(): array|callable
    {
        return [
            'description' => self::faker()->sentence(),
            'statut' => self::faker()->randomElement(['recu', 'en_cours', 'clos']),
            'machine' => MachineFactory::new(),
        ];
    }
}
