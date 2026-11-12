<?php

namespace Kolgaev\Max\Objects;

/**
 * Тело комментария. Вложения не поддерживаются
 */
class CommentMessageBody extends BaseObject
{
    /**
     * Уникальный ID комментария
     * 
     * @return null|string
     */
    public function getMid(): ?string
    {
        return $this->get('mid');
    }

    /**
     * Порядковый номер комментария
     * 
     * @return null|int
     */
    public function getSeq(): ?int
    {
        return $this->get('seq');
    }

    /**
     * Текст комментария
     * 
     * @return null|string
     */
    public function getText(): ?string
    {
        return $this->get('text');
    }

    /**
     * Разметка текста
     * 
     * @return \Kolgaev\Max\Objects\MarkupElement[]
     */
    public function getMarkup(): array
    {
        return collect($this->get('markup'))
            ->map(fn($element) => new MarkupElement($element))
            ->all();
    }
}
