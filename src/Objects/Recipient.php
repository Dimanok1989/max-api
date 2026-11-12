<?php

namespace Kolgaev\Max\Objects;

use Kolgaev\Max\Enums\ChatType;

class Recipient extends BaseObject
{
    /**
     * ID чата
     * 
     * @return null|int
     */
    public function getChatId(): ?int
    {
        return $this->get('chat_id');
    }

    /**
     * Тип чата
     * 
     * @return \Kolgaev\Max\Enums\ChatType|null
     */
    public function getChatType(): ?ChatType
    {
        return ChatType::tryFrom($this->get('chat_type', ''));
    }

    /**
     * Идентификатор пользователя или бота
     * 
     * @return int
     */
    public function getUserId(): int
    {
        return (int)$this->get('user_id');
    }

    /**
     * Идентификатор поста, к которому оставлен комментарий
     * 
     * @return null|string
     */
    public function getPostId(): ?string
    {
        return $this->get('post_id');
    }
}
