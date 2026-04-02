<?php

namespace Kolgaev\Max;

use GuzzleHttp\Client as GuzzleHttp;

final class Client
{
    public const BASE_BOT_URL = 'https://platform-api.max.ru/';

    private $http;

    public function __construct(?string $token = null)
    {
        $this->http = new GuzzleHttp([
            'base_uri' => self::BASE_BOT_URL,
            'headers' => [
                'Authorization' => $token
            ]
        ]);
    }

    private function request($method, $path, $options = [])
    {
        try {
            $resposne = $this->http->request($method, $path, $options);
        } catch (\Exception $e) {
            throw $e;
        }

        return json_decode($resposne->getBody(), true);
    }

    public function get($path, array $params = [])
    {
        return $this->request('GET', $path, ['query' => $params]);
    }
}
