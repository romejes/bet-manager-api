<?php

namespace App\Enums;

enum BetStatusEnum: string
{
    case PENDING = 'Pendiente';
    case WIN = 'Ganada';
    case LOSE = 'Perdida';
    case VOID = 'Anulada';

    /**
     * Retorna todos los valores en un array (útil para seeds o selects)
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
