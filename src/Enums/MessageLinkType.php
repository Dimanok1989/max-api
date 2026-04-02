<?php

namespace Kolgaev\Max\Enums;

/**
 * Тип связанного сообщения
 */
enum MessageLinkType: string
{
    case forward = 'forward';
    case reply = 'reply';
}
