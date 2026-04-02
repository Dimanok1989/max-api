<?php

namespace Kolgaev\Max\Objects;

class Result extends BaseObject
{
    /**
     * Успех обработки
     * 
     * @return bool
     */
    public function isOk()
    {
        return $this->getSuccess();
    }

    /**
     * Результат обработки
     * 
     * @return bool
     */
    public function getSuccess(): bool
    {
        return (bool)$this->get('url');
    }

    /**
     * Объяснительное сообщение, если результат не был успешным
     * 
     * @return null|string
     */
    public function getMessage(): ?string
    {
        return $this->get('message');
    }
}
