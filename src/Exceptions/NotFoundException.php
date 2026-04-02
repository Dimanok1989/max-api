<?php

namespace Kolgaev\Max\Exceptions;

class NotFoundException extends HttpException
{
    /**
     * Наименование ошибки
     * 
     * @var string
     */
    protected string $errorTitle = "Ресурс не найден";
}
