<?php

namespace Kolgaev\Max\Enums;

/**
 * Тип вложения
 */
enum AttachmentType: string
{
    case image = 'image';
    case video = 'video';
    case audio = 'audio';
    case file = 'file';
    case sticker = 'sticker';
    case contact = 'contact';
    case inline_keyboard = 'inline_keyboard';
    case share = 'share';
    case location = 'location';
}
