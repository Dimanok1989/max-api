<?php

namespace Kolgaev\Max\Objects;

use Kolgaev\Max\Enums\MessageLinkType;

/**
 * Пересланное или ответное сообщение
 * 
 * @see https://dev.max.ru/docs-api/objects/Message
 */
class LinkedMessage extends BaseObject
{
    /**
     * Тип связанного сообщения
     * 
     * @return \Kolgaev\Max\Enums\MessageLinkType|null
     */
    public function getType(): ?MessageLinkType
    {
        return MessageLinkType::tryFrom($this->get('type', ''));
    }

    /**
     * Пользователь, отправивший сообщение.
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
     * Чат, в котором сообщение было изначально опубликовано.
     * Только для пересланных сообщений
     * 
     * @return null|int
     */
    public function getChatId(): ?int
    {
        return $this->get('chat_id');
    }

    /**
     * Схема, представляющая тело сообщения
     * 
     * @return \Kolgaev\Max\Objects\MessageBody
     */
    public function getRecipient(): MessageBody
    {
        return new MessageBody($this->get('message'));
    }
}
