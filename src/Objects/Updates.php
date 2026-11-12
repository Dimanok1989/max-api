<?php

namespace Kolgaev\Max\Objects;

class Updates extends BaseObject
{
    /**
     * Страница обновлений
     * 
     * @return \Kolgaev\Max\Objects\Update[]
     */
    public function getUpdates(): array
    {
        return collect($this->get('updates'))
            ->map(fn($update) => new Update($update))
            ->all();
    }

    /**
     * Указатель на следующую страницу данных
     * 
     * @return null|int
     */
    public function getMarker(): ?int
    {
        return $this->get('marker');
    }
}
