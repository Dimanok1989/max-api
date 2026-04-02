<?php

namespace Kolgaev\Max\Enums;

/**
 * Перечень прав пользователя. Возможные значения
 */
enum ChatAdminPermission: string
{
    case read_all_messages = 'read_all_messages';
    case add_remove_members = 'add_remove_members';
    case add_admins = 'add_admins';
    case change_chat_info = 'change_chat_info';
    case pin_message = 'pin_message';
    case write = 'write';
    case can_call = 'can_call';
    case edit_link = 'edit_link';
    case post_edit_delete_message = 'post_edit_delete_message';
    case edit_message = 'edit_message';
    case delete_message = 'delete_message';

    public function description()
    {
        return match ($this) {
            static::read_all_messages => 'Читать все сообщения',
            static::add_remove_members => 'Добавлять/удалять участников',
            static::add_admins => 'Добавлять администраторов',
            static::change_chat_info => 'Изменять информацию о чате',
            static::pin_message => 'Закреплять сообщения',
            static::write => 'Писать сообщения',
            // static::can_call => 'can_call',
            static::edit_link => 'Изменять ссылку на чат',
            // static::post_edit_delete_message => 'post_edit_delete_message',
            // static::edit_message => 'edit_message',
            // static::delete_message => 'delete_message',
            default => null
        };
    }
}
