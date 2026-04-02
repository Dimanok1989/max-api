<?php

namespace Kolgaev\Max\Objects;

class Subscriptions extends BaseObject
{
    /**
     * Список текущих подписок
     * 
     * @return \Kolgaev\Max\Objects\Subscription[]
     */
    public function getSubscriptions(): array
    {
        return collect($this->get('subscriptions'))
            ->map(fn($i) => new Subscription($i))
            ->all();
    }
}
