<?php

namespace Kolgaev\Max\Objects;

use Kolgaev\Max\Enums\MessageLinkType;

/**
 * Ответ на комментарий
 */
class CommentLinkedMessage extends BaseObject
{
    /**
     * Тип связи. Для комментариев поддерживается только reply
     * 
     * @return \Kolgaev\Max\Enums\MessageLinkType|null
     */
    public function getType(): ?MessageLinkType
    {
        return MessageLinkType::tryFrom($this->get('type', ''));
    }

    /**
     * Автор исходного комментария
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
     * Чат, в котором комментарий был опубликован
     * 
     * @return null|int
     */
    public function getChatId(): ?int
    {
        return $this->get('chat_id');
    }

    /**
     * Тело исходного комментария
     * 
     * @return null|\Kolgaev\Max\Objects\CommentMessageBody
     */
    public function getMessage(): ?CommentMessageBody
    {
        return ($message = $this->get('message'))
            ? new CommentMessageBody($message)
            : null;
    }
}
