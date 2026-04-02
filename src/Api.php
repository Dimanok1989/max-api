<?php

namespace Kolgaev\Max;

use Kolgaev\Max\Methods\Bots;

class Api
{
    use Bots;

    private $client;

    public function __construct(?string $token = null)
    {
        $this->client = new Client($token);
    }

    public function get($path, array $params = [])
    {
        return $this->client->get($path, $params);
    }
}
