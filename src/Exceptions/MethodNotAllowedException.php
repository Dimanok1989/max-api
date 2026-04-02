<?php

namespace Kolgaev\Max\Exceptions;

class MethodNotAllowedException extends HttpException
{
    /**
     * Наименование ошибки
     * 
     * @var string
     */
    protected string $errorTitle = "Метод не допускается";
}
