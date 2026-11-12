<?php

namespace Kolgaev\Max\Objects;

/**
 * Токен и URL видео, аудио или файла
 */
class MediaAttachmentPayload extends BaseObject
{
    /**
     * URL вложения.
     * Для видео прямые ссылки возвращает GET /videos/{videoToken}
     * 
     * @return null|string
     */
    public function getUrl(): ?string
    {
        return $this->get('url');
    }

    /**
     * Токен для повторной отправки того же вложения
     * 
     * @return null|string
     */
    public function getToken(): ?string
    {
        return $this->get('token');
    }
}
