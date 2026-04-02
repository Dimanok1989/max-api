<?php

namespace Kolgaev\Max\Enums;

enum UpdateType: string
{
    case message_callback = 'message_callback';
    case message_edited = 'message_edited';
    case message_removed = 'message_removed';
    case bot_added = 'bot_added';
    case bot_removed = 'bot_removed';
    case dialog_muted = 'dialog_muted';
    case dialog_unmuted = 'dialog_unmuted';
    case dialog_cleared = 'dialog_cleared';
    case dialog_removed = 'dialog_removed';
    case user_added = 'user_added';
    case user_removed = 'user_removed';
    case bot_started = 'bot_started';
    case bot_stopped = 'bot_stopped';
    case chat_title_changed = 'chat_title_changed';
}
