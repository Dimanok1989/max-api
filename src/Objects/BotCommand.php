<?php

namespace Kolgaev\Max\Objects;

class BotCommand extends BaseObject
{
    /**
     * Название команды от 1 до 64 символов
     * 
     * @return string
     */
    public function getName(): string
    {
        return $this->get('name');
    }

    /**
     * Описание команды от 1 до 128 символов
     * 
     * @return null|string
     */
    public function getDescription(): ?string
    {
        return $this->get('description');
    }
}
