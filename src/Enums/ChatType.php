<?php

namespace Kolgaev\Max\Enums;

/**
 * Перечень типов чата
 */
enum ChatType: string
{
    case dialog = 'dialog';
    case chat = 'chat';
    case channel = 'channel';

    public function name()
    {
        return match ($this) {
            static::dialog => 'Диалог',
            static::chat => 'Групповой чат',
            static::channel => 'Канал',
        };
    }
}
