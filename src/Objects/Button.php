<?php

namespace Kolgaev\Max\Objects;

use Kolgaev\Max\Enums\ButtonType;

/**
 * Кнопка инлайн-клавиатуры
 */
class Button extends BaseObject
{
    /**
     * Тип кнопки
     * 
     * @return \Kolgaev\Max\Enums\ButtonType|null
     */
    public function getType(): ?ButtonType
    {
        return ButtonType::tryFrom($this->get('type', ''));
    }

    /**
     * Текст на кнопке, от 1 до 128 символов
     * 
     * @return null|string
     */
    public function getText(): ?string
    {
        return $this->get('text');
    }

    /**
     * Данные кнопок callback, clipboard и open_app
     * 
     * @return null|string
     */
    public function getPayload(): ?string
    {
        return $this->get('payload');
    }

    /**
     * Ссылка кнопки типа link, до 2048 символов
     * 
     * @return null|string
     */
    public function getUrl(): ?string
    {
        return $this->get('url');
    }

    /**
     * Для request_geo_location: отправить геопозицию без подтверждения
     * 
     * @return bool
     */
    public function getQuick(): bool
    {
        return (bool)$this->get('quick');
    }

    /**
     * Публичное имя бота, к которому привязано мини-приложение
     * 
     * @return null|string
     */
    public function getWebApp(): ?string
    {
        return $this->get('web_app');
    }

    /**
     * Идентификатор бота, к которому привязано мини-приложение
     * 
     * @return null|int
     */
    public function getContactId(): ?int
    {
        return $this->get('contact_id');
    }
}
