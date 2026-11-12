<?php

namespace Kolgaev\Max\Objects;

class MessageBody extends BaseObject
{
    /**
     * Уникальный ID сообщения
     * 
     * @return null|string
     */
    public function getMid(): ?string
    {
        return $this->get('mid');
    }

    /**
     * ID последовательности сообщения в чате
     * 
     * @return null|int
     */
    public function getSeq(): ?int
    {
        return $this->get('seq');
    }

    /**
     * Новый текст сообщения
     * 
     * @return null|string
     */
    public function getText(): ?string
    {
        return $this->get('text');
    }

    /**
     * Вложения сообщения
     * 
     * @return \Kolgaev\Max\Objects\Attachment[]
     */
    public function getAttachments(): array
    {
        return collect($this->get('attachments'))
            ->map(fn($i) => new Attachment($i))
            ->all();
    }

     /**
     * Разметка текста сообщения
     * 
     * @return \Kolgaev\Max\Objects\MarkupElement[]
     * 
     * @see https://dev.max.ru/docs-api#%D0%A4%D0%BE%D1%80%D0%BC%D0%B0%D1%82%D0%B8%D1%80%D0%BE%D0%B2%D0%B0%D0%BD%D0%B8%D0%B5%20%D1%82%D0%B5%D0%BA%D1%81%D1%82%D0%B0
     */
    public function getMarkup(): array
    {
        return collect($this->get('markup'))
            ->map(fn($i) => new MarkupElement($i))
            ->all();
    }

    /**
     * Статистика сообщения.
     * Возвращается только для постов в каналах
     * 
     * @return null|\Kolgaev\Max\Objects\MessageStat
     */
    public function getStat(): ?MessageStat
    {
        return ($stat = $this->get('stat'))
            ? new MessageStat($stat)
            : null;
    }

    /**
     * Публичная ссылка на пост в канале.
     * Отсутствует для диалогов и групповых чатов
     * 
     * @return null|string
     */
    public function getUrl(): ?string
    {
        return $this->get('url');
    }
}
