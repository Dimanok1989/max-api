<?php

namespace Kolgaev\Max\Methods;

use Kolgaev\Max\Enums\TextFormat;
use Kolgaev\Max\Objects\Message;
use Kolgaev\Max\Objects\NewMessageBody;
use Kolgaev\Max\Objects\NewMessageLink;
use Kolgaev\Max\Objects\Result;
use Kolgaev\Max\Objects\VideoAttachmentDetails;

trait Messages
{
    /**
     * Получение сообщений
     * 
     * @param null|int $chatId
     * @param null|array $messageIds
     * @param null|int $from Время начала для запрашиваемых сообщений (в формате Unix timestamp)
     * @param null|int $to Время окончания для запрашиваемых сообщений (в формате Unix timestamp)
     * @param null|int $count Максимальное количество сообщений в ответе (от 1 до 100)
     * @param null|int $before Сообщения до указанного Unix-времени в миллисекундах
     * @param null|int $after Сообщения после указанного Unix-времени в миллисекундах
     * @return \Illuminate\Support\Collection<int,\Kolgaev\Max\Objects\Message>
     * 
     * @see https://dev.max.ru/docs-api/methods/GET/messages
     */
    public function getMessages(
        ?int $chatId = null,
        ?array $messageIds = null,
        ?int $from = null,
        ?int $to = null,
        ?int $count = null,
        ?int $before = null,
        ?int $after = null,
    ) {

        $params = $this->createParams([
            'chat_id' => $chatId,
            'message_ids' => collect($messageIds)->join(",") ?: null,
            'from' => $to, // Время начала и окончания перепутаны на сервере МАХ
            'to' => $from, // Время начала и окончания перепутаны на сервере МАХ
            'count' => $count,
            'before' => $before,
            'after' => $after,
        ]);

        return collect($this->get("messages", $params)['messages'] ?? [])
            ->map(fn($message) => new Message($message));
    }

    /**
     * Получение сообщения
     * 
     * @param string $messageId ID сообщения (mid), чтобы получить одно сообщение в чате
     * @return \Kolgaev\Max\Objects\Message
     * 
     * @see https://dev.max.ru/docs-api/methods/GET/messages/-messageId-
     */
    public function getMessage(string $messageId)
    {
        return new Message(
            $this->get("/messages/{$messageId}")
        );
    }

    /**
     * Отправка сообщения
     * 
     * @param null|int $userId
     * @param null|int $chatId
     * @param null|string $text
     * @param null|array $attachments
     * @param bool $notify
     * @param null|\Kolgaev\Max\Enums\TextFormat $format
     * @param null|bool $disableLinkPreview
     * @return \Kolgaev\Max\Objects\Message
     * 
     * @see https://dev.max.ru/docs-api/methods/POST/messages
     */
    public function sendMessage(
        ?int $userId = null,
        ?int $chatId = null,
        ?string $text = null,
        ?array $attachments = null,
        ?NewMessageLink $link = null,
        bool $notify = true,
        ?TextFormat $format = null,
        ?bool $disableLinkPreview = null
    ) {

        $query = http_build_query(
            $this->createParams([
                'user_id' => $userId,
                'chat_id' => $chatId,
                'disable_link_preview' => $disableLinkPreview,
            ])
        );

        $params = $this->createParams([
            'text' => $text,
            'attachments' => collect($attachments)->toArray(),
            'link' => $link?->toArray(),
            'notify' => $notify,
            'format' => $format ? $format->value : null,
        ]);

        $response = $this->post("messages?" . $query, $params);

        return new Message($response['message'] ?? $response);
    }

    /**
     * Редактирование сообщение. 
     * Редактирует сообщение в чате. Если поле attachments равно null, вложения
     * текущего сообщения не изменяются. Если в этом поле передан пустой список,
     * все вложения будут удалены
     * 
     * @param string $messageId
     * @param null|string $text Новый текст сообщения
     * @param null|array $attachments Вложения сообщения. Если пусто, все вложения будут удалены
     * @param null|\Kolgaev\Max\Objects\NewMessageLink $link Ссылка на сообщение
     * @param bool $notify Если false, участники чата не будут уведомлены (по умолчанию true)
     * @param null|\Kolgaev\Max\Enums\TextFormat $format
     * @return \Kolgaev\Max\Objects\Result
     * 
     * @see https://dev.max.ru/docs-api/methods/PUT/messages
     */
    public function editMessage(
        string $messageId,
        ?string $text = null,
        ?array $attachments = null,
        ?NewMessageLink $link = null,
        bool $notify = true,
        ?TextFormat $format = null,
    ) {

        $query = http_build_query(['message_id' => $messageId]);

        $params = $this->createParams([
            'text' => $text,
            'attachments' => collect($attachments)->toArray(),
            'link' => $link?->toArray(),
            'notify' => $notify,
            'format' => $format ? $format->value : null,
        ]);

        return new Result(
            $this->put("messages?" . $query, $params)
        );
    }

    /**
     * Удаление сообщения. 
     * Удаляет сообщение в диалоге или чате, если бот имеет разрешение на удаление сообщений
     * 
     * @param string $messageId
     * @return \Kolgaev\Max\Objects\Result
     * 
     * @see https://dev.max.ru/docs-api/methods/DELETE/messages
     */
    public function deleteMessage(string $messageId)
    {
        $query = http_build_query(['message_id' => $messageId]);

        return new Result(
            $this->delete("messages?" . $query)
        );
    }

    /**
     * Получает информацию о видео
     * 
     * @param string $videoToken
     * @return \Kolgaev\Max\Objects\VideoAttachmentDetails
     * 
     * @see https://dev.max.ru/docs-api/methods/GET/videos/-videoToken-
     */
    public function getVideo(string $videoToken)
    {
        return new VideoAttachmentDetails(
            $this->get("videos/{$videoToken}")
        );
    }

    /**
     * Ответ на событие.
     * Этот метод используется для отправки ответа после того, как пользователь нажал на
     * кнопку. Ответом может быть обновленное сообщение и/или одноразовое уведомление
     * для пользователя
     * 
     * @param string $callbackId
     * @param null|\Kolgaev\Max\Objects\NewMessageBody $message
     * @param null|string $notification
     * @param null|bool $disableLinkPreview Если true, сервер не создаёт превью ссылок
     * @return \Kolgaev\Max\Objects\Result
     * 
     * @see https://dev.max.ru/docs-api/methods/POST/answers
     */
    public function answer(
        string $callbackId,
        ?NewMessageBody $message = null,
        ?string $notification = null,
        ?bool $disableLinkPreview = null,
    ) {

        $query = http_build_query($this->createParams([
            'callback_id' => $callbackId,
            'disable_link_preview' => $disableLinkPreview,
        ]));

        $params = $this->createParams([
            'message' => $message?->toArray(),
            'notification' => $notification,
        ]);

        return new Result(
            $this->post("answers?" . $query, $params)
        );
    }
}
