<?php

namespace Kolgaev\Max\Objects;

/**
 * Сообщение в чате
 * 
 * @see https://dev.max.ru/docs-api/objects/Message
 */
class Message extends BaseObject
{
    /**
     * Пользователь, отправивший сообщение
     * 
     * @return null|\Kolgaev\Max\Objects\User
     */
    public function getSender(): ?User
    {
        return ($sender = $this->get('sender'))
            ? new User($sender)
            : null;
    }

    /**
     * Получатель сообщения.
     * Может быть пользователем или чатом
     * 
     * @return \Kolgaev\Max\Objects\Recipient
     */
    public function getRecipient(): Recipient
    {
        return new Recipient($this->get('recipient'));
    }

    /**
     * Время создания сообщения в формате Unix-time
     * 
     * @return null|int
     */
    public function getTimestamp(): ?int
    {
        return $this->get('timestamp');
    }

    /**
     * Пересланное или ответное сообщение
     * 
     * @return null|\Kolgaev\Max\Objects\LinkedMessage
     */
    public function getLink(): ?LinkedMessage
    {
        return ($link = $this->get('link'))
            ? new LinkedMessage($link)
            : null;
    }

    /**
     * Текст и вложения.
     * Может отсутствовать, если сообщение содержит только пересланное сообщение
     * 
     * @return null|\Kolgaev\Max\Objects\MessageBody
     */
    public function getBody(): ?MessageBody
    {
        return ($body = $this->get('body'))
            ? new MessageBody($body)
            : null;
    }

    /**
     * Статистика сообщения. Возвращается только для постов в каналах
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
     * Публичная ссылка на сообщение.
     * Отсутствует у диалогов и непубличных чатов
     * 
     * @return null|string
     */
    public function getUrl(): ?string
    {
        return $this->get('url');
    }
}
