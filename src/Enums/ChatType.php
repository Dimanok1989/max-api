<?php

namespace Kolgaev\Max\Enums;

/**
 * Перечень типов чата
 */
enum ChatType: string
{
    case chat = 'chat';

    public function name()
    {
        return match ($this) {
            static::chat => 'Групповой чат.',
            default => $this->name
        };
    }
}
