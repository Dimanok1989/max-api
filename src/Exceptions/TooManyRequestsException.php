<?php

namespace Kolgaev\Max\Exceptions;

class TooManyRequestsException extends HttpException
{
    /**
     * Наименование ошибки
     * 
     * @var string
     */
    protected string $errorTitle = "Превышено количество запросов";
}
