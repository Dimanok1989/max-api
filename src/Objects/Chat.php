<?php

namespace Kolgaev\Max\Objects;

use Kolgaev\Max\Enums\ChatStatus;
use Kolgaev\Max\Enums\ChatType;

/**
 * Chat
 * 
 * @see https://dev.max.ru/docs-api/objects/Chat
 */
class Chat extends BaseObject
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
    public function getType(): ?ChatType
    {
        return ChatType::tryFrom($this->get('type', ''));
    }

    /**
     * Статус чата
     * 
     * @return \Kolgaev\Max\Enums\ChatStatus|null
     */
    public function getStatus(): ?ChatStatus
    {
        return ChatStatus::tryFrom($this->get('status', ''));
    }

    /**
     * Отображаемое название чата.
     * Может быть `null` для диалогов
     * 
     * @return null|string
     */
    public function getTitle(): ?string
    {
        return $this->get('title');
    }

    /**
     * Иконка чата
     * 
     * @return \Kolgaev\Max\Objects\Image
     */
    public function getIcon(): Image
    {
        return new Image($this->get('icon'));
    }

    /**
     * Время последнего события в чате
     * 
     * @return null|int
     */
    public function getLastEventTime(): ?int
    {
        return $this->get('last_event_time');
    }

    /**
     * Количество участников чата.
     * Для диалогов всегда 2
     * 
     * @return null|int
     */
    public function getParticipantsCount(): ?int
    {
        return $this->get('participants_count');
    }

    /**
     * ID владельца чата
     * 
     * @return null|int
     */
    public function getOwnerId(): ?int
    {
        return $this->get('owner_id');
    }

    /**
     * Участники чата с временем последней активности.
     * Может быть null, если запрашивается список чатов
     * 
     * @return null|object 
     */
    public function getParticipants()
    {
        return $this->get('participants');
    }

    /**
     * Доступен ли чат публично (для диалогов всегда `false`)
     * 
     * @return bool
     */
    public function getIsPublic(): bool
    {
        return (bool)$this->get('is_public');
    }

    /**
     * Ссылка на чат
     * 
     * @return null|string
     */
    public function getLink(): ?string
    {
        return $this->get('link');
    }

    /**
     * Описание чата
     * 
     * @return null|string
     */
    public function getDescription(): ?string
    {
        return $this->get('description');
    }

    /**
     * Данные о пользователе в диалоге (только для чатов типа "dialog")
     * 
     * @return null|\Kolgaev\Max\Objects\User
     */
    public function getDialogWithUser(): ?User
    {
        return ($user = $this->get('dialog_with_user'))
            ? new User($user)
            : null;
    }

    /**
     * ID сообщения, содержащего кнопку, через которую был инициирован чат
     * 
     * @return null|string
     */
    public function getChatMessageId(): ?string
    {
        return $this->get('chat_message_id');
    }

    /**
     * Количество сообщений.
     * Есть у групповых чатов и каналов, отсутствует у диалогов
     * 
     * @return null|int
     */
    public function getMessagesCount(): ?int
    {
        return $this->get('messages_count');
    }

    /**
     * Закреплённое сообщение в чате (возвращается только при запросе конкретного чата)
     * 
     * @return null|\Kolgaev\Max\Objects\Message
     */
    public function getPinnedMessage(): ?Message
    {
        return ($message = $this->get('pinned_message'))
            ? new Message($message)
            : null;
    }
}
