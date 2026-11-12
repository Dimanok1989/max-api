<?php

namespace Kolgaev\Max\Objects;

/**
 * Комментарий к посту в канале
 */
class CommentMessage extends BaseObject
{
    /**
     * Автор комментария.
     * Отсутствует, если комментарий отправлен от имени канала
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
     * Получатель комментария
     * 
     * @return \Kolgaev\Max\Objects\Recipient
     */
    public function getRecipient(): Recipient
    {
        return new Recipient($this->get('recipient'));
    }

    /**
     * Время создания в миллисекундах Unix
     * 
     * @return null|int
     */
    public function getTimestamp(): ?int
    {
        return $this->get('timestamp');
    }

    /**
     * Комментарий, на который дан ответ
     * 
     * @return null|\Kolgaev\Max\Objects\CommentLinkedMessage
     */
    public function getLink(): ?CommentLinkedMessage
    {
        return ($link = $this->get('link'))
            ? new CommentLinkedMessage($link)
            : null;
    }

    /**
     * Текст комментария
     * 
     * @return null|\Kolgaev\Max\Objects\CommentMessageBody
     */
    public function getBody(): ?CommentMessageBody
    {
        return ($body = $this->get('body'))
            ? new CommentMessageBody($body)
            : null;
    }

    /**
     * Статистика. Доступна только для каналов
     * 
     * @return null|\Kolgaev\Max\Objects\MessageStat
     */
    public function getStat(): ?MessageStat
    {
        return ($stat = $this->get('stat'))
            ? new MessageStat($stat)
            : null;
    }
}
