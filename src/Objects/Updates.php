<?php

namespace Kolgaev\Max\Objects;

class Updates extends BaseObject
{
    /**
     * @return \Kolgaev\Max\Enums\Update[]
     */
    public function getUpdates(): array
    {
        return collect($this->get('update_type', ''))
            ->map(fn($i) => new Update($i))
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
