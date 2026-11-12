<?php

namespace Kolgaev\Max\Methods;

use Kolgaev\Max\Enums\UploadType;
use Kolgaev\Max\Objects\UploadEndpoint;

trait Upload
{
    /**
     * URL для последующей загрузки файла.
     * Допустимые типы: image, video, audio, file.
     * Параметр type=photo больше не поддерживается
     * 
     * @param \Kolgaev\Max\Enums\UploadType|string $type
     * @return \Kolgaev\Max\Objects\UploadEndpoint
     * 
     * @see https://dev.max.ru/docs-api/methods/POST/uploads
     */
    public function getUploadUrl(UploadType|string $type)
    {
        $type = $type instanceof UploadType ? $type->value : $type;

        return new UploadEndpoint(
            $this->post('uploads?type=' . rawurlencode($type))
        );
    }

    /**
     * Загружает файл и возвращает данные вложения: токен или набор фотографий.
     * Сначала запрашивает URL, затем отправляет файл полем `data`
     * 
     * @param \Kolgaev\Max\Enums\UploadType|string $type
     * @param string $path Путь к локальному файлу
     * @param null|string $filename Имя файла в запросе. По умолчанию берётся из пути
     * @return array
     * 
     * @see https://dev.max.ru/docs-api/methods/POST/uploads
     */
    public function upload(UploadType|string $type, string $path, ?string $filename = null)
    {
        $endpoint = $this->getUploadUrl($type);

        return $this->uploadFile($endpoint->getUrl(), $path, $filename);
    }
}
