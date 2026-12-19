<?php

namespace App\Factory;

use App\Entity\Piece;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Piece>
 */
final class PieceFactory extends PersistentObjectFactory
{
    public static function class(): string
    {
        return Piece::class;
    }

    protected function defaults(): array|callable
    {
        return [
            'nom' => self::faker()->words(3, true),
        ];
    }
}
