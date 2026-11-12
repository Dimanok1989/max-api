<?php

namespace Kolgaev\Max\Methods;

use Kolgaev\Max\Objects\BotCommand;
use Kolgaev\Max\Objects\BotInfo;

trait Bots
{
    /**
     * Получение информации о боте
     * 
     * @return \Kolgaev\Max\Objects\BotInfo
     * 
     * @see https://dev.max.ru/docs-api/methods/GET/me
     */
    public function getMe()
    {
        return new BotInfo(
            $this->get('me')
        );
    }

    /**
     * Редактирование команд бота.
     * Переданный список полностью заменяет текущие команды.
     * Пустой список удаляет все команды
     * 
     * @param array $commands Список команд: ['name' => string, 'description' => ?string]
     * @return \Kolgaev\Max\Objects\BotCommand[]
     * 
     * @see https://dev.max.ru/docs-api/methods/PATCH/me/commands
     */
    public function editCommands(array $commands)
    {
        $response = $this->patch('me/commands', [
            'commands' => collect($commands)
                ->map(fn($command) => $command instanceof BotCommand ? $command->all() : $command)
                ->values()
                ->all(),
        ]);

        return collect($response['commands'] ?? [])
            ->map(fn($command) => new BotCommand($command))
            ->all();
    }
}
