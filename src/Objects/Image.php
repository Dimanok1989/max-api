<?php

namespace Kolgaev\Max\Objects;

class Image extends BaseObject
{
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