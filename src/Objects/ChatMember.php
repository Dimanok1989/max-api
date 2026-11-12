<?php

namespace Kolgaev\Max\Objects;

use Kolgaev\Max\Enums\ChatAdminPermission;

/**
 * Объект включает общую информацию о пользователе или боте, URL аватара и описание
 * (при наличии). Дополнительно содержит данные для пользователей-участников
 * чата. Возвращается только при вызове некоторых методов группы /chats,
 * например `GET /chats/{chatId}/members`
 * 
 * @see https://dev.max.ru/docs-api/objects/ChatMember
 */
class ChatMember extends User
{
    /**
     * Является ли пользователь владельцем чата
     * 
     * @return bool
     */
    public function getIsOwner(): bool
    {
        return (bool)$this->get('is_owner');
    }

    /**
     * Является ли пользователь администратором чата
     * 
     * @return bool
     */
    public function getIsAdmin(): bool
    {
        return (bool)$this->get('is_admin');
    }

    /**
     * Дата присоединения к чату в формате Unix time
     * 
     * @return int
     */
    public function getJoinTime(): int
    {
        return (int)$this->get('join_time');
    }

    /**
     * Время последней активности в чате или канале, Unix-время в миллисекундах
     * 
     * @return null|int
     */
    public function getLastAccessTime(): ?int
    {
        return $this->get('last_access_time');
    }

    /**
     * Перечень прав пользователя. Возможные значения
     * 
     * @return null|array
     */
    public function getPermissions(): ?array
    {
        return collect($this->get('permissions'))
            ->map(function ($permit) {
                try {
                    return ChatAdminPermission::tryFrom($permit);
                } catch (\Exception) {
                    return null;
                }
            })
            ->filter()
            ->values()
            ->all();
    }

    /**
     * Заголовок, который будет показан на клиенте.
     * Если пользователь администратор или владелец и ему не установлено это
     * название, то поле не передаётся, клиенты на своей стороне подменят на
     * "владелец" или "админ"
     * 
     * @return null|string
     */
    public function getAlias(): ?string
    {
        return $this->get('alias');
    }
}
