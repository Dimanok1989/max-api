<?php

namespace Kolgaev\Max\Methods;

use Kolgaev\Max\Objects\BotInfo;

trait Bots
{
    /**
     * Получение информации о боте
     * 
     * @return \Kolgaev\Max\Objects\BotInfo
     * 
     * @see https://dev.max.ru/docs-api/methods/GET/me
     */
    public function getMe()
    {
        return new BotInfo(
            $this->get('me')
        );
    }
}
