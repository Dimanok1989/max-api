<?php

namespace Kolgaev\Max\Objects;

use Kolgaev\Max\Enums\AttachmentType;

class AttachmentRequest extends BaseObject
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
     * @return \Kolgaev\Max\Objects\PhotoAttachmentPayload
     */
    public function getPayload(): PhotoAttachmentPayload
    {
        return new PhotoAttachmentPayload($this->get('payload'));
    }
}