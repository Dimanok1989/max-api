<?php

namespace Kolgaev\Max\Objects;

use Kolgaev\Max\Enums\ChatAdminPermission;
use Kolgaev\Max\Enums\UpdateType;

/**
 * Объект Update представляет различные типы событий, произошедших в чате
 * 
 * @see https://dev.max.ru/docs-api/objects/Update
 */
class Update extends BaseObject
{
    /**
     * Тип события
     * 
     * @return \Kolgaev\Max\Enums\UpdateType|null
     */
    public function getUpdateType(): ?UpdateType
    {
        return UpdateType::tryFrom(
            $this->get('update_type', '')
        );
    }

    /**
     * @return \Kolgaev\Max\Enums\UpdateType|null
     * 
     * @deprecated Используйте getUpdateType()
     */
    public function getFormat(): ?UpdateType
    {
        return $this->getUpdateType();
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
     * Сообщение или комментарий, к которому относится событие
     * 
     * @return null|\Kolgaev\Max\Objects\Message
     */
    public function getMessage(): ?Message
    {
        return ($message = $this->get('message'))
            ? new Message($message)
            : null;
    }

    /**
     * Нажатие кнопки
     * 
     * @return null|\Kolgaev\Max\Objects\Callback
     */
    public function getCallback(): ?Callback
    {
        return ($callback = $this->get('callback'))
            ? new Callback($callback)
            : null;
    }

    /**
     * Текущий язык пользователя в формате IETF BCP 47.
     * Доступно только в диалогах
     * 
     * @return null|string
     */
    public function getUserLocale(): ?string
    {
        return $this->get('user_locale');
    }

    /**
     * Идентификатор чата, в котором произошло событие
     * 
     * @return null|int
     */
    public function getChatId(): ?int
    {
        return $this->get('chat_id');
    }

    /**
     * Пользователь, который выполнил действие
     * 
     * @return null|\Kolgaev\Max\Objects\User
     */
    public function getUser(): ?User
    {
        return ($user = $this->get('user'))
            ? new User($user)
            : null;
    }

    /**
     * Идентификатор пользователя
     * 
     * @return null|int
     */
    public function getUserId(): ?int
    {
        return $this->get('user_id');
    }

    /**
     * Идентификатор удалённого сообщения или комментария
     * 
     * @return null|string
     */
    public function getMessageId(): ?string
    {
        return $this->get('message_id');
    }

    /**
     * Идентификатор поста, к которому относится комментарий
     * 
     * @return null|string
     */
    public function getPostId(): ?string
    {
        return $this->get('post_id');
    }

    /**
     * Данные глубокой ссылки при запуске бота, до 512 символов
     * 
     * @return null|string
     */
    public function getPayload(): ?string
    {
        return $this->get('payload');
    }

    /**
     * Новое название чата
     * 
     * @return null|string
     */
    public function getTitle(): ?string
    {
        return $this->get('title');
    }

    /**
     * Событие произошло в канале
     * 
     * @return bool
     */
    public function getIsChannel(): bool
    {
        return (bool)$this->get('is_channel');
    }

    /**
     * Пользователь, который пригласил участника.
     * Пусто, если участник вошёл по ссылке
     * 
     * @return null|int
     */
    public function getInviterId(): ?int
    {
        return $this->get('inviter_id');
    }

    /**
     * Администратор, который удалил участника.
     * Пусто, если участник вышел сам
     * 
     * @return null|int
     */
    public function getAdminId(): ?int
    {
        return $this->get('admin_id');
    }

    /**
     * Unix-время, до которого диалог отключён
     * 
     * @return null|int
     */
    public function getMutedUntil(): ?int
    {
        return $this->get('muted_until');
    }

    /**
     * Бот, у которого изменились права администратора
     * 
     * @return null|int
     */
    public function getBotId(): ?int
    {
        return $this->get('bot_id');
    }

    /**
     * Бот остался администратором чата или канала
     * 
     * @return bool
     */
    public function getIsAdmin(): bool
    {
        return (bool)$this->get('is_admin');
    }

    /**
     * Права бота-администратора
     * 
     * @return \Kolgaev\Max\Enums\ChatAdminPermission[]
     */
    public function getPermissions(): array
    {
        return collect($this->get('permissions'))
            ->map(fn($permission) => ChatAdminPermission::tryFrom($permission))
            ->filter()
            ->values()
            ->all();
    }
}
