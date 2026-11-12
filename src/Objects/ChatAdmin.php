<?php

namespace Kolgaev\Max\Objects;

/**
 * Администратор, которого нужно назначить в чате или канале
 */
class ChatAdmin extends BaseObject
{
    /**
     * Идентификатор пользователя
     * 
     * @return int
     */
    public function getUserId(): int
    {
        return (int)$this->get('user_id');
    }

    /**
     * Права администратора
     * 
     * @return array
     */
    public function getPermissions(): array
    {
        return collect($this->get('permissions'))->all();
    }

    /**
     * Подпись администратора в чате
     * 
     * @return null|string
     */
    public function getAlias(): ?string
    {
        return $this->get('alias');
    }
}
