<?php

namespace Kolgaev\Max\Exceptions;

use Exception;
use Throwable;

abstract class HttpException extends Exception
{
    /**
     * Наименование ошибки
     * 
     * @var string
     */
    protected string $errorTitle;

    /**
     * Код ошибки в системе Мах
     * 
     * @var null|string
     */
    protected ?string $errorCode;

    /**
     * Инициализация исключения
     * 
     * @param string $message The Exception message to throw.
     * @param int $code The Exception code.
     * @param null|\Throwable $previous The previous throwable used for the exception chaining.
     * @param null|string $errorCode Код ошибки в системе Мах
     * @return void
     */
    public function __construct(
        string $message = "",
        int $code = 0,
        ?Throwable $previous = null,
        ?string $errorCode = null,
    ) {

        $this->errorCode = $errorCode;

        parent::__construct($message, $code, $previous);
    }

    /**
     * Возвращает код ответа сервера
     * 
     * @return int
     */
    public function getStatusCode(): int
    {
        return $this->code;
    }

    /**
     * Возвращает наименование ошибки
     * 
     * @return string
     */
    public function getErrorTitle(): string
    {
        return $this->errorTitle;
    }

    /**
     * Возвращает код ошибки в системе Мах
     * 
     * @return null|string
     */
    public function getErrorCode(): ?string
    {
        return $this->errorCode;
    }
}
