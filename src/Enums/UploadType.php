<?php

namespace Kolgaev\Max\Enums;

/**
 * Тип загружаемого файла
 */
enum UploadType: string
{
    case image = 'image';
    case video = 'video';
    case audio = 'audio';
    case file = 'file';
}
