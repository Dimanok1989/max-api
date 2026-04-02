<?php

namespace Kolgaev\Max\Exceptions;

class BadRequestException extends HttpException
{
    /**
     * Наименование ошибки
     * 
     * @var string
     */
    protected string $errorTitle = "Недействительный запрос";
}