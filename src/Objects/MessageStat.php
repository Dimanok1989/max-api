<?php

namespace Kolgaev\Max\Objects;

class MessageStat extends BaseObject
{
    /**
     * Количество пользователей, которые увидели пост в канале.
     * Просмотр засчитывается, когда пост попадает в область видимости экрана
     * 
     * @return null|int
     */
    public function getViews(): ?int
    {
        return $this->get('views');
    }
}