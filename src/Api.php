<?php

namespace Kolgaev\Max;

use Error;

class Api
{
    use Methods\Bots,
        Methods\Messages,
        Methods\Subscriptions,
        Methods\Upload;

    /**
     * Http клиент API
     * 
     * @var \Kolgaev\Max\Client
     */
    private $client;

    /**
     * Инициализация клиента API
     * 
     * @param null|string $token
     * @return void
     */
    public function __construct(?string $token = null)
    {
        $this->client = new Client($token);
    }

    /**
     * Вызывает метод клиента
     * 
     * @param mixed $name
     * @param mixed $attributes
     * @return mixed
     */
    public function __call($name, $attributes)
    {
        if (method_exists($this->client, $name)) {
            return $this->client->$name(...$attributes);
        }

        throw new Error("Вызван несуществующий метод MAX API [$name]");
    }

    public static function normalizeParams(array $params)
    {
        return collect($params)->filter()->all();
    }
}
