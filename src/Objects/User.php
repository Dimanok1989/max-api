<?php

namespace Kolgaev\Max\Objects;

/**
 * Объект содержит общую информацию о пользователе или боте без аватара
 * 
 * @see https://dev.max.ru/docs-api/objects/User
 */
class User extends BaseObject
{
    /**
     * Идентификатор пользователя или бота
     * 
     * @return int
     */
    public function getUserId(): int
    {
        return (int)$this->get('user_id');
    }

    /**
     * Устаревшее поле, скоро будет удалено
     * 
     * @return null|string
     */
    public function getName(): ?string
    {
        return $this->get('name');
    }

    /**
     * Отображаемое имя пользователя или бота
     * 
     * @return string
     */
    public function getFirstName(): string
    {
        return (string)$this->get('first_name');
    }

    /**
     * Отображаемая фамилия пользователя. Для ботов это поле не возвращается
     * 
     * @return null|string
     */
    public function getLastName(): ?string
    {
        return $this->get('last_name');
    }

    /**
     * Никнейм бота или уникальное публичное имя пользователя. В случае с пользователем
     * может быть `null`, если тот недоступен или имя не задано
     * 
     * @return null|string
     */
    public function getUsername(): ?string
    {
        return $this->get('username');
    }

    /**
     * Определяет факт бота
     * 
     * @return bool
     */
    public function getIsBot(): bool
    {
        return (bool)$this->get('is_bot');
    }

    /**
     * Время последней активности пользователя или бота в MAX (Unix-время
     * в миллисекундах). Если пользователь отключил в настройках профиля
     * мессенджера MAX возможность видеть, что он в сети онлайн, поле
     * может не возвращаться
     * 
     * @return null|int
     */
    public function getLastActivityTime(): ?int
    {
        return $this->get('last_activity_time');
    }

    /**
     * Описание пользователя или бота. В случае с пользователем может
     * принимать значение null, если описание не заполнено
     * 
     * До 16000 символов
     * 
     * @return null|string
     */
    public function getDescription(): ?string
    {
        return $this->get('description');
    }

    /**
     * URL аватара пользователя или бота в уменьшенном размере
     * 
     * @return null|string
     */
    public function getAvatarUrl(): ?string
    {
        return $this->get('avatar_url');
    }

    /**
     * URL аватара пользователя или бота в полном размере
     * 
     * @return null|string
     */
    public function getFullAvatarUrl(): ?string
    {
        return $this->get('full_avatar_url');
    }
}
