<?php

namespace Kolgaev\Max\Methods;

use Kolgaev\Max\Enums\UpdateType;
use Kolgaev\Max\Objects\Result;
use Kolgaev\Max\Objects\Subscriptions as SubscriptionsResult;
use Kolgaev\Max\Objects\Updates;

trait Subscriptions
{
    /**
     * Получение подписок
     * 
     * @return \Kolgaev\Max\Objects\Subscriptions
     * 
     * @see https://dev.max.ru/docs-api/methods/GET/subscriptions
     */
    public function getSubscriptions()
    {
        return new SubscriptionsResult(
            $this->get('subscriptions')
        );
    }

    /**
     * Подписка на обновления
     * 
     * Метод настраивает доставку событий бота через Webhook — основной механизм
     * получения событий в продуктовых интеграциях. При активной подписке Long
     * Polling не работает
     *
     * @param string $url
     * @param array $updateTypes
     * @param null|string $secret
     * @return array
     * 
     * @see https://dev.max.ru/docs-api/methods/POST/subscriptions
     */
    public function setSubscription(string $url, array $updateTypes = [], ?string $secret = null)
    {
        $params = collect([
            'url' => $url,
            'update_types' => $this->prepareUpdateTypes($updateTypes),
            'secret' => $secret,
        ])->filter()->all();

        return new Result(
            $this->post('subscriptions', $params)
        );
    }

    /**
     * Отписка от обновлений.
     * Отписывает бота от получения обновлений через Webhook. После вызова этого метода
     * бот перестаёт получать уведомления о новых событиях, и становится доступна
     * доставка уведомлений через API с длительным опросом
     * 
     * @param string $url
     * @return array
     * 
     * @see https://dev.max.ru/docs-api/methods/DELETE/subscriptions
     */
    public function deleteSubscription(string $url)
    {
        return new Result(
            $this->delete('subscriptions', ['url' => $url])
        );
    }

    /**
     * Получение обновлений.
     * 
     * Этот метод можно использовать для получения обновлений при разработке и тестировании,
     * если ваш бот не подписан на Webhook. Для production-окружения рекомендуем использовать Webhook
     * 
     * Метод использует долгий опрос (long polling). Каждое обновление имеет свой номер
     * последовательности. Свойство `marker` в ответе указывает на следующее ожидаемое обновление.
     * 
     * Все предыдущие обновления считаются завершёнными после прохождения параметра `marker`. Если
     * параметр `marker` **не передан**, бот получит все обновления, произошедшие после
     * последнего подтверждения
     * 
     * @param int $limit
     * @param null|int $timeout
     * @param null|int $marker
     * @param array $types
     * @return \Kolgaev\Max\Objects\Updates
     * 
     * @see https://dev.max.ru/docs-api/methods/GET/updates
     */
    public function getUpdates(
        int $limit = 100,
        ?int $timeout = null,
        ?int $marker = null,
        array $types = []
    ) {

        $params = collect([
            'limit' => $limit,
            'timeout' => $timeout,
            'marker' => $marker,
            'types' => implode(",", $this->prepareUpdateTypes($types))
        ])->filter()->all();

        return new Updates(
            $this->get('updates', $params)
        );
    }

    /**
     * Нормализует массив с типами обновлений
     * 
     * @param array $types
     * @return array
     */
    private function prepareUpdateTypes(array $types): array
    {
        return collect($types)
            ->map(function ($item) {
                if ($item instanceof UpdateType) {
                    return $item->value;
                } else if (is_string($item)) {
                    return UpdateType::tryFrom($item)?->value;
                }
            })
            ->filter()
            ->values()
            ->all();
    }
}
