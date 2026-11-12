<?php

namespace Kolgaev\Max\Objects;

/**
 * Данные контакта
 */
class ContactAttachmentPayload extends BaseObject
{
    /**
     * Контакт в формате VCF
     * 
     * @return null|string
     */
    public function getVcfInfo(): ?string
    {
        return $this->get('vcf_info');
    }

    /**
     * Хеш VCF
     * 
     * @return null|string
     */
    public function getHash(): ?string
    {
        return $this->get('hash');
    }

    /**
     * Пользователь из контакта
     * 
     * @return null|\Kolgaev\Max\Objects\User
     */
    public function getMaxInfo(): ?User
    {
        return ($info = $this->get('max_info'))
            ? new User($info)
            : null;
    }
}
