<?php

namespace Kolgaev\Max\Objects;

/**
 * Превью внешней ссылки
 */
class ShareAttachmentPayload extends BaseObject
{
    /**
     * URL, для которого построено превью
     * 
     * @return null|string
     */
    public function getUrl(): ?string
    {
        return $this->get('url');
    }

    /**
     * Токен вложения
     * 
     * @return null|string
     */
    public function getToken(): ?string
    {
        return $this->get('token');
    }
}
