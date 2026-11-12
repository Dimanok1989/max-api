<?php

namespace Kolgaev\Max\Objects;

/**
 * Нажатие кнопки
 * 
 * @see https://dev.max.ru/docs-api/objects/Update
 */
class Callback extends BaseObject
{
    /**
     * Unix-время нажатия в миллисекундах
     * 
     * @return null|int
     */
    public function getTimestamp(): ?int
    {
        return $this->get('timestamp');
    }

    /**
     * Идентификатор нажатия. Его нужно передать в POST /answers
     * 
     * @return null|string
     */
    public function getCallbackId(): ?string
    {
        return $this->get('callback_id');
    }

    /**
     * Данные кнопки
     * 
     * @return null|string
     */
    public function getPayload(): ?string
    {
        return $this->get('payload');
    }

    /**
     * Пользователь, который нажал кнопку
     * 
     * @return null|\Kolgaev\Max\Objects\User
     */
    public function getUser(): ?User
    {
        return ($user = $this->get('user'))
            ? new User($user)
            : null;
    }
}
