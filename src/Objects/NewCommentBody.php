<?php

namespace Kolgaev\Max\Objects;

use Kolgaev\Max\Enums\TextFormat;

/**
 * Тело нового комментария. Вложения не поддерживаются
 */
class NewCommentBody extends BaseObject
{
    /**
     * Текст комментария, до 4000 символов
     * 
     * @return null|string
     */
    public function getText(): ?string
    {
        return $this->get('text');
    }

    /**
     * Ссылка на комментарий. Для комментариев допустим только ответ
     * 
     * @return null|\Kolgaev\Max\Objects\NewMessageLink
     */
    public function getLink(): ?NewMessageLink
    {
        return ($link = $this->get('link'))
            ? new NewMessageLink($link)
            : null;
    }

    /**
     * Формат текста
     * 
     * @return \Kolgaev\Max\Enums\TextFormat|null
     */
    public function getFormat(): ?TextFormat
    {
        return TextFormat::tryFrom($this->get('format', ''));
    }
}
