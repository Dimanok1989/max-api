<?php

namespace Kolgaev\Max\Objects;

/**
 * Адрес, на который нужно загрузить файл
 * 
 * @see https://dev.max.ru/docs-api/methods/POST/uploads
 */
class UploadEndpoint extends BaseObject
{
    /**
     * URL загрузки
     * 
     * @return string
     */
    public function getUrl(): string
    {
        return (string)$this->get('url');
    }

    /**
     * Токен видео или аудио, если сервер вернул его сразу
     * 
     * @return null|string
     */
    public function getToken(): ?string
    {
        return $this->get('token');
    }
}
