<?php

namespace Kolgaev\Max\Methods;

use Kolgaev\Max\Enums\TextFormat;
use Kolgaev\Max\Objects\CommentMessage;
use Kolgaev\Max\Objects\CommentMessageList;
use Kolgaev\Max\Objects\NewMessageLink;
use Kolgaev\Max\Objects\Result;

trait Comments
{
    /**
     * Комментарии к посту в канале.
     * Список идёт от новых к старым
     * 
     * @param string $messageId ID поста
     * @param null|array $commentIds
     * @param null|int $before Комментарии до указанного Unix-времени в миллисекундах
     * @param null|int $after Комментарии после указанного Unix-времени в миллисекундах
     * @param null|int $count От 1 до 100
     * @return \Kolgaev\Max\Objects\CommentMessageList
     * 
     * @see https://dev.max.ru/docs-api/methods/GET/messages/-messageId-/comments
     */
    public function getComments(
        string $messageId,
        ?array $commentIds = null,
        ?int $before = null,
        ?int $after = null,
        ?int $count = null,
    ) {

        $params = $this->createParams([
            'comment_ids' => collect($commentIds)->join(",") ?: null,
            'before' => $before,
            'after' => $after,
            'count' => $count,
        ]);

        return new CommentMessageList(
            $this->get("messages/{$messageId}/comments", $params)
        );
    }

    /**
     * Получение одного комментария
     * 
     * @param string $messageId ID поста
     * @param string $commentId ID комментария
     * @return \Kolgaev\Max\Objects\CommentMessage
     * 
     * @see https://dev.max.ru/docs-api/methods/GET/messages/-messageId-/comments/-commentId-
     */
    public function getComment(string $messageId, string $commentId)
    {
        return new CommentMessage(
            $this->get("messages/{$messageId}/comments/{$commentId}")
        );
    }

    /**
     * Отправка комментария к посту.
     * Вложения в комментариях не поддерживаются
     * 
     * @param string $messageId ID поста
     * @param null|string $text До 4000 символов
     * @param null|\Kolgaev\Max\Objects\NewMessageLink $link Для комментариев допустим только тип reply
     * @param null|\Kolgaev\Max\Enums\TextFormat $format
     * @param null|bool $disableLinkPreview Если true, сервер не создаёт превью ссылок
     * @return \Kolgaev\Max\Objects\CommentMessage
     * 
     * @see https://dev.max.ru/docs-api/methods/POST/messages/-messageId-/comments
     */
    public function sendComment(
        string $messageId,
        ?string $text = null,
        ?NewMessageLink $link = null,
        ?TextFormat $format = null,
        ?bool $disableLinkPreview = null,
    ) {

        $query = http_build_query($this->createParams([
            'disable_link_preview' => $disableLinkPreview,
        ]));

        $params = $this->createParams([
            'text' => $text,
            'link' => $link?->all(),
            'format' => $format?->value,
        ]);

        $uri = "messages/{$messageId}/comments" . ($query !== '' ? "?{$query}" : '');
        $response = $this->post($uri, $params);

        return new CommentMessage($response['message'] ?? $response);
    }

    /**
     * Редактирование комментария
     * 
     * @param string $messageId ID поста
     * @param string $commentId ID комментария
     * @param null|string $text До 4000 символов
     * @param null|\Kolgaev\Max\Objects\NewMessageLink $link
     * @param null|\Kolgaev\Max\Enums\TextFormat $format
     * @return \Kolgaev\Max\Objects\Result
     * 
     * @see https://dev.max.ru/docs-api/methods/PUT/messages/-messageId-/comments
     */
    public function editComment(
        string $messageId,
        string $commentId,
        ?string $text = null,
        ?NewMessageLink $link = null,
        ?TextFormat $format = null,
    ) {

        $query = http_build_query(['comment_id' => $commentId]);

        $params = $this->createParams([
            'text' => $text,
            'link' => $link?->all(),
            'format' => $format?->value,
        ]);

        return new Result(
            $this->put("messages/{$messageId}/comments?{$query}", $params)
        );
    }

    /**
     * Удаление комментария
     * 
     * @param string $messageId ID поста
     * @param string $commentId ID комментария
     * @return \Kolgaev\Max\Objects\Result
     * 
     * @see https://dev.max.ru/docs-api/methods/DELETE/messages/-messageId-/comments
     */
    public function deleteComment(string $messageId, string $commentId)
    {
        $query = http_build_query(['comment_id' => $commentId]);

        return new Result(
            $this->delete("messages/{$messageId}/comments?{$query}")
        );
    }
}
