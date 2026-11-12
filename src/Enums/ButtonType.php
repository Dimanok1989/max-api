<?php

namespace Kolgaev\Max\Enums;

/**
 * Тип кнопки инлайн-клавиатуры
 */
enum ButtonType: string
{
    case callback = 'callback';
    case link = 'link';
    case request_geo_location = 'request_geo_location';
    case request_contact = 'request_contact';
    case message = 'message';
    case open_app = 'open_app';
    case clipboard = 'clipboard';
}
