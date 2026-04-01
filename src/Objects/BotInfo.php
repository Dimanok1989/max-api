<?php

namespace Kolgaev\Max\Objects;

/**
 * Объект включает общую информацию о боте, URL аватара и описание. Дополнительно
 * содержит список команд, поддерживаемых ботом. Возвращается только при вызове
 * метода `GET /me`
 * 
 * @see https://dev.max.ru/docs-api/objects/BotInfo
 */
class BotInfo extends User
{
    /**
     * Команды, поддерживаемые ботом
     * 
     * @return null|BotCommand[]
     */
    public function getCommands()
    {
        return collect($this->get('commands'))
            ->map(fn($c) => new BotCommand($c))
            ->all() ?: null;
    }
}
