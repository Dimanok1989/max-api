<?php

namespace Kolgaev\Max\Exceptions;

class UnprocessableEntityException extends HttpException
{
    /**
     * Наименование ошибки
     * 
     * @var string
     */
    protected string $errorTitle = "Необрабатываемый экземпляр";
}