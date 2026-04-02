<?php

namespace Kolgaev\Max\Objects;

class PhotoAttachmentRequestPayload extends BaseObject
{
    /**
     * Любой внешний URL изображения, которое вы хотите прикрепить
     * 
     * @return null|string
     */
    public function getUrl(): ?string
    {
        return $this->get('url');
    }

    /**
     * Токен существующего вложения
     * 
     * @return null|string
     */
    public function getToken(): ?string
    {
        return $this->get('token');
    }

    /**
     * Уникальный ID этого изображения
     * 
     * @return null|int
     */
    public function getPhotos(): ?int
    {
        return ($photos = $this->get('photos'))
            ? new BaseObject($photos)
            : null;
    }
}
