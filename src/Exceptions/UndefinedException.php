<?php

namespace Kolgaev\Max\Exceptions;

class UndefinedException extends HttpException
{
    /**
     * Наименование ошибки
     * 
     * @var string
     */
    protected string $errorTitle = "Неопределенная ошибка";
}
