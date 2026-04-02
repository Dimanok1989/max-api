<?php

namespace Kolgaev\Max\Exceptions;

class ServiceUnavailableException extends HttpException
{
    /**
     * Наименование ошибки
     * 
     * @var string
     */
    protected string $errorTitle = "Сервис недоступен";
}
