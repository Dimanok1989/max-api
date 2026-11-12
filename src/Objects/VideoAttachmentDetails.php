<?php

namespace Kolgaev\Max\Objects;

/**
 * Подробности видеовложения: ссылки, превью и размеры
 * 
 * @see https://dev.max.ru/docs-api/methods/GET/videos/-videoToken-
 */
class VideoAttachmentDetails extends BaseObject
{
    /**
     * Токен видео
     * 
     * @return null|string
     */
    public function getToken(): ?string
    {
        return $this->get('token');
    }

    /**
     * Ссылки на воспроизведение и скачивание
     * 
     * @return null|\Kolgaev\Max\Objects\VideoUrls
     */
    public function getUrls(): ?VideoUrls
    {
        return ($urls = $this->get('urls'))
            ? new VideoUrls($urls)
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
     * Ширина
     * 
     * @return null|int
     */
    public function getWidth(): ?int
    {
        return $this->get('width');
    }

    /**
     * Высота
     * 
     * @return null|int
     */
    public function getHeight(): ?int
    {
        return $this->get('height');
    }

    /**
     * Длительность в секундах
     * 
     * @return null|int
     */
    public function getDuration(): ?int
    {
        return $this->get('duration');
    }
}
