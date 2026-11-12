<?php

namespace Kolgaev\Max\Objects;

/**
 * Прямые ссылки на видео
 */
class VideoUrls extends BaseObject
{
    /**
     * @return null|string
     */
    public function getMp41080(): ?string
    {
        return $this->get('mp4_1080');
    }

    /**
     * @return null|string
     */
    public function getMp4720(): ?string
    {
        return $this->get('mp4_720');
    }

    /**
     * @return null|string
     */
    public function getMp4480(): ?string
    {
        return $this->get('mp4_480');
    }

    /**
     * @return null|string
     */
    public function getMp4360(): ?string
    {
        return $this->get('mp4_360');
    }

    /**
     * @return null|string
     */
    public function getMp4240(): ?string
    {
        return $this->get('mp4_240');
    }

    /**
     * @return null|string
     */
    public function getMp4144(): ?string
    {
        return $this->get('mp4_144');
    }

    /**
     * Ссылка на HLS-поток
     * 
     * @return null|string
     */
    public function getHls(): ?string
    {
        return $this->get('hls');
    }
}
