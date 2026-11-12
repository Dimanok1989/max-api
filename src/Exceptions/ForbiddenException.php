<?php

namespace Kolgaev\Max\Exceptions;

class ForbiddenException extends HttpException
{
    /**
     * Наименование ошибки
     * 
     * @var string
     */
    protected string $errorTitle = "Доступ запрещён";
}
