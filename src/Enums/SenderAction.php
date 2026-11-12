<?php

namespace Kolgaev\Max\Enums;

/**
 * Действие, которое бот показывает участникам чата
 */
enum SenderAction: string
{
    case typing_on = 'typing_on';
    case sending_photo = 'sending_photo';
    case sending_video = 'sending_video';
    case sending_audio = 'sending_audio';
    case sending_file = 'sending_file';
    case mark_seen = 'mark_seen';
}
