<?php

namespace Kolgaev\Max\Objects;

/**
 * Причина, по которой пользователя не удалось добавить в чат
 */
class FailedUserDetails extends BaseObject
{
    /**
     * Код ошибки.
     * `add.participant.privacy` — настройки приватности,
     * `add.participant.not.found` — пользователь не найден
     * 
     * @return null|string
     */
    public function getErrorCode(): ?string
    {
        return $this->get('error_code');
    }

    /**
     * Идентификаторы пользователей, для которых возникла эта ошибка
     * 
     * @return int[]
     */
    public function getUserIds(): array
    {
        return collect($this->get('user_ids'))
            ->map(fn($id) => (int)$id)
            ->all();
    }
}
