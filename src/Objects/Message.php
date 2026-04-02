<?php

namespace Kolgaev\Max\Objects;

/**
 * Сообщение в чате
 * 
 * @see https://dev.max.ru/docs-api/objects/Message
 */
class Message extends BaseObject
{
    /**
     * Пользователь, отправивший сообщение
     * 
     * @return null|\Kolgaev\Max\Objects\User
     */
    public function getSender(): ?User
    {
        return ($sender = $this->get('sender'))
            ? new User($sender)
            : null;
    }

    /**
     * Получатель сообщения.
     * Может быть пользователем или чатом
     * 
     * @return \Kolgaev\Max\Objects\Recipient
     */
    public function getRecipient(): Recipient
    {
        return new Recipient($this->get('recipient'));
    }

    /**
     * Время создания сообщения в формате Unix-time
     * 
     * @return null|int
     */
    public function getTimestamp(): ?int
    {
        return $this->get('timestamp');
    }
}
