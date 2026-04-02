<?php

namespace Kolgaev\Max\Objects;

class PhotoAttachmentPayload extends BaseObject
{
    /**
     * Уникальный ID этого изображения
     * 
     * @return null|int
     */
    public function getPhotoId(): ?int
    {
        return $this->get('photo_id');
    }

    /**
     * @return null|string
     */
    public function getToken(): ?string
    {
        return $this->get('token');
    }

    /**
     * URL изображения
     * 
     * @return null|string
     */
    public function getUrl(): ?string
    {
        return $this->get('url');
    }
}
