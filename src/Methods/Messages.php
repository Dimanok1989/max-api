<?php

namespace Kolgaev\Max\Methods;

use Kolgaev\Max\Enums\TextFormat;
use Kolgaev\Max\Objects\Message;

trait Messages
{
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
