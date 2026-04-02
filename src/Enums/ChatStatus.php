<?php

namespace Kolgaev\Max\Enums;

/**
 * Перечень прав пользователя. Возможные значения
 */
enum ChatStatus: string
{
    case active = 'active';
    case removed = 'removed';
    case left = 'left';
    case closed = 'closed';

    public function description()
    {
        return match ($this) {
            static::active => 'Бот является активным участником чата',
            static::removed => 'Бот был удалён из чата',
            static::left => 'Бот покинул чат',
            static::closed => 'Чат был закрыт',
            default => null
        };
    }
}
