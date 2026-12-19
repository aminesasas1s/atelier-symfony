<?php

namespace App\Factory;

use App\Entity\Machine;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Machine>
 */
final class MachineFactory extends PersistentObjectFactory
{
    public static function class(): string
    {
        return Machine::class;
    }

    protected function defaults(): array|callable
    {
        return [
            'serie' => self::faker()->unique()->bothify('??##'),
            'marque' => self::faker()->company(),
            'personne' => PersonneFactory::new(),
        ];
    }
}
