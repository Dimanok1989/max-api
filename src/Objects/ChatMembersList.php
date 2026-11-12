<?php

namespace Kolgaev\Max\Objects;

/**
 * Страница участников чата или канала
 * 
 * @see https://dev.max.ru/docs-api/objects/ChatMember
 */
class ChatMembersList extends BaseObject
{
    /**
     * Участники
     * 
     * @return \Kolgaev\Max\Objects\ChatMember[]
     */
    public function getMembers(): array
    {
        return collect($this->get('members'))
            ->map(fn($member) => new ChatMember($member))
            ->all();
    }

    /**
     * Указатель на следующую страницу
     * 
     * @return null|int
     */
    public function getMarker(): ?int
    {
        return $this->get('marker');
    }
}
