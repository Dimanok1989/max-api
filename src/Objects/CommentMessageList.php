<?php

namespace Kolgaev\Max\Objects;

/**
 * Страница комментариев к посту
 */
class CommentMessageList extends BaseObject
{
    /**
     * Комментарии от новых к старым
     * 
     * @return \Kolgaev\Max\Objects\CommentMessage[]
     */
    public function getMessages(): array
    {
        return collect($this->get('messages'))
            ->map(fn($message) => new CommentMessage($message))
            ->all();
    }
}
