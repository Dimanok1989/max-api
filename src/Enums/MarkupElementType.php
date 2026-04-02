<?php

namespace Kolgaev\Max\Enums;

/**
 * Тип элемента разметки
 */
enum MarkupElementType: string
{
    case emphasized = 'emphasized';
    case monospaced = 'monospaced';
    case link = 'link';
    case strikethrough = 'strikethrough';
    case underline = 'underline';
    case user_mention = 'user_mention';
}
