<?php

namespace Kolgaev\Max\Methods;

use Kolgaev\Max\Enums\ChatAdminPermission;
use Kolgaev\Max\Enums\SenderAction;
use Kolgaev\Max\Objects\Chat;
use Kolgaev\Max\Objects\ChatAdmin;
use Kolgaev\Max\Objects\ChatMember;
use Kolgaev\Max\Objects\ChatMembersList;
use Kolgaev\Max\Objects\Message;
use Kolgaev\Max\Objects\ModifyMembersResult;
use Kolgaev\Max\Objects\PhotoAttachmentRequestPayload;
use Kolgaev\Max\Objects\Result;

trait Chats
{
    /**
     * Получение информации о чате или канале
     * 
     * @param int $chatId
     * @return \Kolgaev\Max\Objects\Chat
     * 
     * @see https://dev.max.ru/docs-api/methods/GET/chats/-chatId-
     */
    public function getChat(int $chatId)
    {
        return new Chat(
            $this->get("chats/{$chatId}")
        );
    }

    /**
     * Изменение информации о чате или канале: названия, иконки, описания
     * 
     * @param int $chatId
     * @param null|string $title Название, от 1 до 200 символов
     * @param null|string $description Описание до 16000 символов. Пустая строка удаляет описание
     * @param null|\Kolgaev\Max\Objects\PhotoAttachmentRequestPayload|array $icon
     * @param null|string $pin ID сообщения, которое нужно закрепить
     * @param null|bool $notify Уведомить участников системным сообщением
     * @return \Kolgaev\Max\Objects\Chat
     * 
     * @see https://dev.max.ru/docs-api/methods/PATCH/chats/-chatId-
     */
    public function editChat(
        int $chatId,
        ?string $title = null,
        ?string $description = null,
        PhotoAttachmentRequestPayload|array|null $icon = null,
        ?string $pin = null,
        ?bool $notify = null,
    ) {

        $params = $this->createParams([
            'title' => $title,
            'description' => $description,
            'icon' => $icon instanceof PhotoAttachmentRequestPayload ? $icon->all() : $icon,
            'pin' => $pin,
            'notify' => $notify,
        ]);

        return new Chat(
            $this->patch("chats/{$chatId}", $params)
        );
    }

    /**
     * Отправка действия бота в чат: набор текста, отправка медиа, отметка о прочтении
     * 
     * @param int $chatId
     * @param \Kolgaev\Max\Enums\SenderAction|string $action
     * @return \Kolgaev\Max\Objects\Result
     * 
     * @see https://dev.max.ru/docs-api/methods/POST/chats/-chatId-/actions
     */
    public function sendAction(int $chatId, SenderAction|string $action)
    {
        return new Result(
            $this->post("chats/{$chatId}/actions", [
                'action' => $action instanceof SenderAction ? $action->value : $action,
            ])
        );
    }

    /**
     * Получение закреплённого сообщения
     * 
     * @param int $chatId
     * @return null|\Kolgaev\Max\Objects\Message
     * 
     * @see https://dev.max.ru/docs-api/methods/GET/chats/-chatId-/pin
     */
    public function getPinnedMessage(int $chatId): ?Message
    {
        $message = $this->get("chats/{$chatId}/pin")['message'] ?? null;

        return $message ? new Message($message) : null;
    }

    /**
     * Закрепление сообщения в чате или канале
     * 
     * @param int $chatId
     * @param string $messageId
     * @param null|bool $notify Уведомить участников системным сообщением
     * @return \Kolgaev\Max\Objects\Result
     * 
     * @see https://dev.max.ru/docs-api/methods/PUT/chats/-chatId-/pin
     */
    public function pinMessage(int $chatId, string $messageId, ?bool $notify = null)
    {
        return new Result(
            $this->put("chats/{$chatId}/pin", $this->createParams([
                'message_id' => $messageId,
                'notify' => $notify,
            ]))
        );
    }

    /**
     * Открепление сообщения в чате или канале
     * 
     * @param int $chatId
     * @return \Kolgaev\Max\Objects\Result
     * 
     * @see https://dev.max.ru/docs-api/methods/DELETE/chats/-chatId-/pin
     */
    public function unpinMessage(int $chatId)
    {
        return new Result(
            $this->delete("chats/{$chatId}/pin")
        );
    }

    /**
     * Информация об участии бота в чате или канале
     * 
     * @param int $chatId
     * @return \Kolgaev\Max\Objects\ChatMember
     * 
     * @see https://dev.max.ru/docs-api/methods/GET/chats/-chatId-/members/me
     */
    public function getMembership(int $chatId)
    {
        return new ChatMember(
            $this->get("chats/{$chatId}/members/me")
        );
    }

    /**
     * Выход бота из чата или канала
     * 
     * @param int $chatId
     * @return \Kolgaev\Max\Objects\Result
     * 
     * @see https://dev.max.ru/docs-api/methods/DELETE/chats/-chatId-/members/me
     */
    public function leaveChat(int $chatId)
    {
        return new Result(
            $this->delete("chats/{$chatId}/members/me")
        );
    }

    /**
     * Список администраторов чата или канала.
     * Бот должен быть администратором
     * 
     * @param int $chatId
     * @return \Kolgaev\Max\Objects\ChatMembersList
     * 
     * @see https://dev.max.ru/docs-api/methods/GET/chats/-chatId-/members/admins
     */
    public function getAdmins(int $chatId)
    {
        return new ChatMembersList(
            $this->get("chats/{$chatId}/members/admins")
        );
    }

    /**
     * Назначение администраторов чата или канала
     * 
     * @param int $chatId
     * @param array $admins Список администраторов: user_id, permissions и необязательный alias
     * @return \Kolgaev\Max\Objects\Result
     * 
     * @see https://dev.max.ru/docs-api/methods/POST/chats/-chatId-/members/admins
     */
    public function addAdmins(int $chatId, array $admins)
    {
        return new Result(
            $this->post("chats/{$chatId}/members/admins", [
                'admins' => $this->adminPayload($admins),
            ])
        );
    }

    /**
     * Снятие прав администратора
     * 
     * @param int $chatId
     * @param int $userId
     * @return \Kolgaev\Max\Objects\Result
     * 
     * @see https://dev.max.ru/docs-api/methods/DELETE/chats/-chatId-/members/admins/-userId-
     */
    public function removeAdmin(int $chatId, int $userId)
    {
        return new Result(
            $this->delete("chats/{$chatId}/members/admins/{$userId}")
        );
    }

    /**
     * Участники чата или канала
     * 
     * @param int $chatId
     * @param null|array $userIds Если передан, параметры count и marker игнорируются
     * @param null|int $marker Указатель на следующую страницу
     * @param null|int $count Количество участников, от 1 до 100
     * @return \Kolgaev\Max\Objects\ChatMembersList
     * 
     * @see https://dev.max.ru/docs-api/methods/GET/chats/-chatId-/members
     */
    public function getMembers(
        int $chatId,
        ?array $userIds = null,
        ?int $marker = null,
        ?int $count = null,
    ) {

        $params = $this->createParams([
            'user_ids' => collect($userIds)->join(",") ?: null,
            'marker' => $marker,
            'count' => $count,
        ]);

        return new ChatMembersList(
            $this->get("chats/{$chatId}/members", $params)
        );
    }

    /**
     * Добавление участников в чат.
     * С 9 сентября 2026 работа метода ограничена
     * 
     * @param int $chatId
     * @param array $userIds Не больше 100 идентификаторов
     * @return \Kolgaev\Max\Objects\ModifyMembersResult
     * 
     * @see https://dev.max.ru/docs-api/methods/POST/chats/-chatId-/members
     */
    public function addMembers(int $chatId, array $userIds)
    {
        return new ModifyMembersResult(
            $this->post("chats/{$chatId}/members", [
                'user_ids' => array_values($userIds),
            ])
        );
    }

    /**
     * Удаление участника из чата или канала
     * 
     * @param int $chatId
     * @param int $userId
     * @param null|bool $block Заблокировать пользователя. Только для чатов с публичной или приватной ссылкой
     * @return \Kolgaev\Max\Objects\Result
     * 
     * @see https://dev.max.ru/docs-api/methods/DELETE/chats/-chatId-/members
     */
    public function removeMember(int $chatId, int $userId, ?bool $block = null)
    {
        return new Result(
            $this->delete("chats/{$chatId}/members", $this->createParams([
                'user_id' => $userId,
                'block' => $block,
            ]))
        );
    }

    /**
     * Приводит список администраторов к телу запроса
     * 
     * @param array $admins
     * @return array
     */
    private function adminPayload(array $admins): array
    {
        return collect($admins)
            ->map(function ($admin) {
                $data = $admin instanceof ChatAdmin ? $admin->all() : $admin;

                if (isset($data['permissions'])) {
                    $data['permissions'] = collect($data['permissions'])
                        ->map(fn($permission) => $permission instanceof ChatAdminPermission ? $permission->value : $permission)
                        ->values()
                        ->all();
                }

                return collect($data)
                    ->filter(fn($value) => !is_null($value))
                    ->all();
            })
            ->values()
            ->all();
    }
}
