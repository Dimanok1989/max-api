<?php

namespace Kolgaev\Max\Objects;

use Kolgaev\Max\Enums\UpdateType;

/**
 * Объект Update представляет различные типы событий, произошедших в чате
 */
class Update extends BaseObject
{
    /**
     * @return \Kolgaev\Max\Enums\UpdateType|null
     */
    public function getFormat(): ?UpdateType
    {
        return UpdateType::tryFrom(
            $this->get('update_type', '')
        );
    }

    /**
     * Unix-время, когда произошло событие
     * 
     * @return null|int
     */
    public function getTimestamp(): ?int
    {
        return $this->get('timestamp');
    }

    /**
     * Новое созданное сообщение
     * 
     * @return \Kolgaev\Max\Objects\Message
     */
    public function getMessage(): Message
    {
        return new Message($this->get('message'));
    }

    /**
     * Текущий язык пользователя в формате IETF BCP 47. Доступно только в диалогах
     * 
     * @return null|string 
     */
    public function getUserLocale(): ?string
    {
        return $this->get('user_locale');
    }
}
