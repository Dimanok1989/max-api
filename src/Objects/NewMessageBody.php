<?php

namespace Kolgaev\Max\Objects;

use Kolgaev\Max\Enums\TextFormat;

/**
 * @see https://dev.max.ru/docs-api/objects/NewMessageBody
 */
class NewMessageBody extends BaseObject
{
    /**
     * Новый текст сообщения.
     * До 4000 символов
     * 
     * @return null|string
     */
    public function getText(): ?string
    {
        return $this->get('text');
    }

    /**
     * Вложения сообщения.
     * Если пусто, все вложения будут удалены
     * 
     * @return \Kolgaev\Max\Objects\AttachmentRequest[]
     */
    public function getAttachments(): array
    {
        return collect($this->get('attachments'))
            ->map(fn($i) => new AttachmentRequest($i))
            ->all();
    }

    /**
     * Ссылка на сообщение
     * 
     * @return null|\Kolgaev\Max\Objects\NewMessageLink
     */
    public function getLink(): ?NewMessageLink
    {
        return ($data = $this->get('link'))
            ? new NewMessageLink($data)
            : null;
    }

    /**
     * @return null|\Kolgaev\Max\Objects\NewMessageLink
     * 
     * @deprecated Используйте getLink()
     */
    public function getType(): ?NewMessageLink
    {
        return $this->getLink();
    }

    /**
     * Если false, участники чата не будут уведомлены (по умолчанию true)
     * 
     * @return bool
     */
    public function getNotify(): bool
    {
        return (bool)$this->get('notify');
    }

    /**
     * Если установлен, текст сообщения будет форматирован данным способом
     * 
     * @return \Kolgaev\Max\Enums\TextFormat|null
     */
    public function getFormat(): ?TextFormat
    {
        return TextFormat::tryFrom($this->get('format', ''));
    }
}
