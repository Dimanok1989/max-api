<?php

namespace Kolgaev\Max\Objects;

/**
 * Результат изменения списка участников
 */
class ModifyMembersResult extends Result
{
    /**
     * Идентификаторы пользователей, которых не удалось добавить
     * 
     * @return int[]
     */
    public function getFailedUserIds(): array
    {
        return collect($this->get('failed_user_ids'))
            ->map(fn($id) => (int)$id)
            ->all();
    }

    /**
     * Причины, по которым пользователей не удалось добавить
     * 
     * @return \Kolgaev\Max\Objects\FailedUserDetails[]
     */
    public function getFailedUserDetails(): array
    {
        return collect($this->get('failed_user_details'))
            ->map(fn($details) => new FailedUserDetails($details))
            ->all();
    }
}
