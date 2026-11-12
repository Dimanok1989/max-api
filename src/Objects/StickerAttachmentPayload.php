<?php

namespace Kolgaev\Max\Objects;

/**
 * Данные стикера
 */
class StickerAttachmentPayload extends MediaAttachmentPayload
{
    /**
     * Идентификатор стикера
     * 
     * @return null|string
     */
    public function getCode(): ?string
    {
        return $this->get('code');
    }
}
