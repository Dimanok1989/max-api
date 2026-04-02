<?php

namespace Kolgaev\Max\Objects;

use Kolgaev\Max\Enums\MessageLinkType;

class NewMessageLink extends BaseObject
{
    /**
     * Тип связанного сообщения
     * 
     * @return \Kolgaev\Max\Enums\MessageLinkType|null
     */
    public function getType(): ?MessageLinkType
    {
        return MessageLinkType::tryFrom($this->get('type', ''));
    }

    /**
     * ID сообщения исходного сообщения
     * 
     * @return null|string
     */
    public function getMid(): ?string
    {
        return $this->get('mid');
    }
}
