<?php

namespace Kolgaev\Max\Objects;

use Kolgaev\Max\Enums\AttachmentType;

class Attachment extends BaseObject
{
    /**
     * Тип вложения
     * 
     * @return \Kolgaev\Max\Enums\AttachmentType|null
     */
    public function getType(): ?AttachmentType
    {
        return AttachmentType::tryFrom($this->get('type', ''));
    }

    /**
     * Данные вложения. Класс зависит от типа
     * 
     * @return \Kolgaev\Max\Objects\BaseObject
     */
    public function getPayload(): BaseObject
    {
        $payload = $this->get('payload') ?? [];

        return match ($this->getType()) {
            AttachmentType::image => new PhotoAttachmentPayload($payload),
            AttachmentType::video, AttachmentType::audio, AttachmentType::file => new MediaAttachmentPayload($payload),
            AttachmentType::sticker => new StickerAttachmentPayload($payload),
            AttachmentType::contact => new ContactAttachmentPayload($payload),
            AttachmentType::inline_keyboard => new Keyboard($payload),
            AttachmentType::share => new ShareAttachmentPayload($payload),
            default => new MediaAttachmentPayload($payload),
        };
    }

    /**
     * Имя файла
     * 
     * @return null|string
     */
    public function getFilename(): ?string
    {
        return $this->get('filename');
    }

    /**
     * Размер файла в байтах
     * 
     * @return null|int
     */
    public function getSize(): ?int
    {
        return $this->get('size');
    }

    /**
     * Ширина видео или стикера
     * 
     * @return null|int
     */
    public function getWidth(): ?int
    {
        return $this->get('width');
    }

    /**
     * Высота видео или стикера
     * 
     * @return null|int
     */
    public function getHeight(): ?int
    {
        return $this->get('height');
    }

    /**
     * Длительность видео в секундах
     * 
     * @return null|int
     */
    public function getDuration(): ?int
    {
        return $this->get('duration');
    }

    /**
     * Расшифровка аудио
     * 
     * @return null|string
     */
    public function getTranscription(): ?string
    {
        return $this->get('transcription');
    }

    /**
     * Широта
     * 
     * @return null|float
     */
    public function getLatitude(): ?float
    {
        return ($latitude = $this->get('latitude')) !== null
            ? (float)$latitude
            : null;
    }

    /**
     * Долгота
     * 
     * @return null|float
     */
    public function getLongitude(): ?float
    {
        return ($longitude = $this->get('longitude')) !== null
            ? (float)$longitude
            : null;
    }

    /**
     * Превью видео
     * 
     * @return null|\Kolgaev\Max\Objects\PhotoAttachmentPayload
     */
    public function getThumbnail(): ?PhotoAttachmentPayload
    {
        return ($thumbnail = $this->get('thumbnail'))
            ? new PhotoAttachmentPayload($thumbnail)
            : null;
    }

    /**
     * Заголовок превью ссылки
     * 
     * @return null|string
     */
    public function getTitle(): ?string
    {
        return $this->get('title');
    }

    /**
     * Описание превью ссылки
     * 
     * @return null|string
     */
    public function getDescription(): ?string
    {
        return $this->get('description');
    }

    /**
     * Изображение превью ссылки
     * 
     * @return null|string
     */
    public function getImageUrl(): ?string
    {
        return $this->get('image_url');
    }
}