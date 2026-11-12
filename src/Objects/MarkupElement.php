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

    /**
     * URL ссылки в тексте
     * 
     * @return null|string
     */
    public function getUrl(): ?string
    {
        return $this->get('url');
    }

    /**
     * Ник упомянутого пользователя
     * 
     * @return null|string
     */
    public function getUserLink(): ?string
    {
        return $this->get('user_link');
    }

    /**
     * Идентификатор упомянутого пользователя без ника
     * 
     * @return null|int
     */
    public function getUserId(): ?int
    {
        return $this->get('user_id');
    }
}
