<?php

namespace Kolgaev\Max\Enums;

/**
 * Тип элемента разметки
 */
enum MarkupElementType: string
{
    case strong = 'strong';
    case emphasized = 'emphasized';
    case monospaced = 'monospaced';
    case link = 'link';
    case strikethrough = 'strikethrough';
    case underline = 'underline';
    case user_mention = 'user_mention';
    case heading = 'heading';
    case highlighted = 'highlighted';
    case quote = 'quote';
}
