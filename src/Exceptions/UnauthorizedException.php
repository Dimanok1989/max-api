<?php

namespace Kolgaev\Max\Exceptions;

class UnauthorizedException extends HttpException
{
    /**
     * Наименование ошибки
     * 
     * @var string
     */
    protected string $errorTitle = "Ошибка аутентификации";
}
