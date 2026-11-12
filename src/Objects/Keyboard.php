<?php

namespace Kolgaev\Max\Objects;

/**
 * Инлайн-клавиатура: ряды кнопок
 */
class Keyboard extends BaseObject
{
    /**
     * Кнопки по рядам
     * 
     * @return \Kolgaev\Max\Objects\Button[][]
     */
    public function getButtons(): array
    {
        return collect($this->get('buttons'))
            ->map(fn($row) => collect($row)->map(fn($button) => new Button($button))->all())
            ->all();
    }
}
