<?php

namespace Kolgaev\Max\Objects;

use Kolgaev\Max\Enums\MarkupElementType;

class MarkupElement extends BaseObject
{
    /**
     * Тип элемента разметки
     * 
     * @return null|\Kolgaev\Max\Enums\MarkupElementType
     */
    public function getType(): ?MarkupElementType
    {
        return MarkupElementType::tryFrom(
            $this->get('type', '')
        );
    }

    /**
     * Индекс начала элемента разметки в тексте. Нумерация с нуля
     * 
     * @return null|int
     */
    public function getFrom(): ?int
    {
        return $this->get('from');
    }

    /**
     * Длина элемента разметки
     * 
     * @return null|int
     */
    public function getLength(): ?int
    {
        return $this->get('length');
    }
}
