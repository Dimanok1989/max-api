<?php

namespace Kolgaev\Max\Methods;

use Carbon\Carbon;
use Kolgaev\Max\Api;
use Kolgaev\Max\Enums\TextFormat;
use Kolgaev\Max\Exceptions\UnprocessableEntityException;
use Kolgaev\Max\Objects\Message;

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
     * @return \Illuminate\Support\Collection<int,\Kolgaev\Max\Objects\Message>
     */
    public function getMessages(
        ?int $chatId = null,
        ?array $messageIds = null,
        ?int $from = null,
        ?int $to = null,
        ?int $count = null,
    ) {

        $params = [
            'chat_id' => $chatId,
            'message_ids' => collect($messageIds)->join(",") ?: null,
            'from' => $to, // Время начала и окончания перепутаны на сервере МАХ
            'to' => $from, // Время начала и окончания перепутаны на сервере МАХ
            'count' => $count,
        ];

        return collect($this->get("messages", Api::normalizeParams($params))['messages'] ?? [])
            ->map(fn($message) => new Message($message));
    }

    /**
     * Отправка сообщения
     * 
     * @param null|int $userId
     * @param null|int $chatId
     * @param null|string $text
     * @param null|\Kolgaev\Max\Enums\TextFormat $format
     * @param null|bool $disableLinkPreview
     * @param null|bool $notify
     * @return \Kolgaev\Max\Objects\Message
     * 
     * @see https://dev.max.ru/docs-api/methods/POST/messages
     */
    public function sendMessage(
        ?int $userId = null,
        ?int $chatId = null,
        ?string $text = null,
        ?TextFormat $format = null,
        ?bool $disableLinkPreview = null,
        ?bool $notify = true,
    ) {

        $query = http_build_query(
            collect([
                'user_id' => $userId,
                'chat_id' => $chatId,
                'disable_link_preview' => $disableLinkPreview,
            ])->filter(fn($i) => !is_null($i))->all()
        );

        $params = collect([
            'text' => $text,
            'notify' => $notify,
            'format' => $format ? $format->value : null,
        ])->filter(fn($i) => !is_null($i))->all();

        return new Message(
            $this->post("messages?" . $query, $params)
        );
    }
}
