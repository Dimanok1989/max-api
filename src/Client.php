<?php

namespace Kolgaev\Max;

use GuzzleHttp\Client as GuzzleHttp;

final class Client
{
    /** @var string Базовая ссылка API сервера */
    public const BASE_BOT_URL = 'https://platform-api2.max.ru/';

    /**
     * Клиент взаимодействия с сервером API
     * 
     * @var \GuzzleHttp\Client
     */
    private $http;

    /**
     * Инициализация клиента
     * 
     * @param null|string $token
     * @return void
     */
    public function __construct(?string $token = null)
    {
        $this->http = new GuzzleHttp([
            'base_uri' => self::BASE_BOT_URL,
            'headers' => [
                'Authorization' => $token
            ]
        ]);
    }

    /**
     * Отправляет GET запрос
     */
    public function get(string $uri, array $params = [],)
    {
        return $this->request('GET', $uri, ['query' => $params]);
    }

    /**
     * Отправляет POST запрос
     */
    public function post(string $uri, array $params = [])
    {
        return $this->request('POST', $uri, ['json' => $params]);
    }

    /**
     * Отправляет PUT запрос
     */
    public function put(string $uri, array $params = [])
    {
        return $this->request('PUT', $uri, ['json' => $params]);
    }

    /**
     * Отправляет PATCH запрос
     */
    public function patch(string $uri, array $params = [])
    {
        return $this->request('PATCH', $uri, ['json' => $params]);
    }

    /**
     * Загружает файл multipart-запросом на URL, полученный из POST /uploads
     * 
     * @param string $url
     * @param string $path
     * @param null|string $filename
     * @return array
     */
    public function uploadFile(string $url, string $path, ?string $filename = null)
    {
        $response = $this->http->request('POST', $url, [
            'multipart' => [
                [
                    'name' => 'data',
                    'contents' => fopen($path, 'r'),
                    'filename' => $filename ?? basename($path),
                ],
            ],
        ]);

        return json_decode($response->getBody(), true) ?? [];
    }

    /**
     * Отправляет DELETE запрос
     */
    public function delete(string $uri, array $params = [])
    {
        parse_str(explode("?", $uri)[1] ?? "", $query);

        if (!empty($query)) {
            $params = [...$params, ...$query];
        }

        return $this->request('DELETE', $uri, ['query' => $params]);
    }

    // private function parseQuery($uri)
    // {
    //     $data = explode("?", $uri);
    //     parse_str($data[1] ?? "", $query);
    //     return [
    //         'uri' => $data[0] ?? $uri,
    //         'query' => $query,
    //     ];
    // }

    /**
     * Отправляет запрос на сервер
     * 
     * @param string $method
     * @param string|\Psr\Http\Message\UriInterface $uri
     * @param array $options
     */
    private function request(string $method, $uri = '', array $options = [])
    {
        try {
            $resposne = $this->http->request($method, $uri, $options);
        } catch (\GuzzleHttp\Exception\ClientException $clientException) {

            $resposne = $clientException->getResponse();
            $status = $resposne->getStatusCode();
            $json = json_decode($resposne->getBody(), true);

            $exception = match ($status) {
                400 => Exceptions\BadRequestException::class,
                401 => Exceptions\UnauthorizedException::class,
                403 => Exceptions\ForbiddenException::class,
                404 => Exceptions\NotFoundException::class,
                405 => Exceptions\MethodNotAllowedException::class,
                429 => Exceptions\TooManyRequestsException::class,
                503 => Exceptions\ServiceUnavailableException::class,
                default => Exceptions\UndefinedException::class,
            };

            throw new $exception(
                (string)data_get($json, 'message'),
                (int)$status,
                $clientException,
                data_get($json, 'code')
            );
        } catch (\Exception $e) {
            throw $e;
        }

        return json_decode($resposne->getBody(), true);
    }
}
