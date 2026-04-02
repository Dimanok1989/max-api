<?php

namespace Kolgaev\Max\Objects;

class Subscription extends BaseObject
{
    /**
     * URL вебхука
     * 
     * @return null|string
     */
    public function getUrl(): ?string
    {
        return $this->get('url');
    }

    /**
     * Unix-время, когда была создана подписка
     * 
     * @return null|int
     */
    public function getTime(): ?int
    {
        return $this->get('time');
    }

    /**
     * Типы обновлений, на которые подписан бот
     * 
     * @return string
     */
    public function getDescription(): array
    {
        return collect($this->get('update_types'))->all();
    }
}
