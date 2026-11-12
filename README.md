# kolgaev/max-api

Неофициальный PHP-клиент [Bot API мессенджера MAX](https://dev.max.ru/docs-api/). Пакет вызывает методы платформы, разбирает JSON в объекты и переводит HTTP-ошибки в исключения.

Запросы уходят на `https://platform-api2.max.ru`. Токен передаётся заголовком `Authorization`.

Клиент покрывает бота, сообщения, комментарии к постам, чаты, подписки, long polling и загрузку файлов. Полный список методов — в [docs/methods.md](docs/methods.md).

## Требования

- PHP 8.2 или новее
- Расширения `json` и `curl`
- [Сертификат Минцифры](https://dev.max.ru/docs-api/) в доверенных, если платформа открывается через него

## Установка

```bash
composer require kolgaev/max-api
```

Для копии репозитория рядом с проектом подключите её как path-репозиторий:

```json
{
    "repositories": [
        {
            "type": "path",
            "url": "../max-api"
        }
    ],
    "require": {
        "kolgaev/max-api": "*"
    }
}
```

Токен бота создаётся в разделе «Чат-боты» на платформе MAX или в мини-приложении «MAX для бизнеса». Храните его в переменной окружения и не публикуйте в репозитории.

## Быстрый старт

```php
use Kolgaev\Max\Api;

$api = new Api(getenv('MAX_BOT_TOKEN'));

$bot = $api->getMe();

echo $bot->getFirstName();
```

Объекты ответа наследуют коллекцию Laravel: у них есть именованные геттеры и доступ к исходному полю через `get()`.

```php
$message = $api->sendMessage(userId: 123456, text: 'Привет');

echo $message->getBody()?->getText();
echo $message->getBody()?->getMid();
```

Получатель — либо `userId` для диалога, либо `chatId` для группового чата и канала.

## Сообщения

```php
use Kolgaev\Max\Enums\MessageLinkType;
use Kolgaev\Max\Enums\TextFormat;
use Kolgaev\Max\Objects\NewMessageLink;

$api->sendMessage(
    chatId: $chatId,
    text: '<b>Готово</b>',
    format: TextFormat::html,
    disableLinkPreview: true,
);

$api->sendMessage(
    chatId: $chatId,
    text: 'Ответ',
    link: new NewMessageLink([
        'type' => MessageLinkType::reply->value,
        'mid' => $messageId,
    ]),
);
```

Кнопка передаётся вложением `inline_keyboard`:

```php
$api->sendMessage(
    userId: $userId,
    text: 'Выберите действие',
    attachments: [[
        'type' => 'inline_keyboard',
        'payload' => [
            'buttons' => [[
                [
                    'type' => 'callback',
                    'text' => 'Подтвердить',
                    'payload' => 'confirm',
                ],
                [
                    'type' => 'link',
                    'text' => 'Сайт',
                    'url' => 'https://example.com',
                ],
            ]],
        ],
    ]],
);
```

Текст можно форматировать значениями `TextFormat::markdown` и `TextFormat::html`. В `editMessage()` передавайте актуальный список вложений: пустой список удаляет их.

```php
$result = $api->editMessage($messageId, text: 'Новый текст', attachments: $attachments);

if ($result->isOk()) {
    // сообщение обновлено
}
```

После нажатия callback-кнопки ответьте методом `answer()`. В `message` можно передать обновлённое сообщение, в `notification` — короткое уведомление пользователю.

```php
use Kolgaev\Max\Objects\NewMessageBody;

$api->answer(
    callbackId: $callbackId,
    message: new NewMessageBody(['text' => 'Принято']),
    notification: 'Готово',
);
```

## События

Для рабочей среды используйте Webhook. Сервер должен принимать HTTPS на порту 443. Пока подписка активна, long polling не доставляет события.

```php
use Kolgaev\Max\Enums\UpdateType;

$api->setSubscription(
    url: 'https://example.com/max/webhook',
    updateTypes: [
        UpdateType::message_created,
        UpdateType::message_callback,
        UpdateType::bot_started,
    ],
    secret: 'webhook-secret',
);
```

`secret` состоит из 5–256 символов: латиница, цифры, `_` и `-`. Платформа присылает его в заголовке `X-Max-Bot-Api-Secret`. Тело запроса — объект `Update`:

```php
use Kolgaev\Max\Enums\UpdateType;
use Kolgaev\Max\Objects\Update;

$update = new Update(json_decode(file_get_contents('php://input'), true));

if ($update->getUpdateType() === UpdateType::message_created) {
    $message = $update->getMessage();
    $chatId = $message?->getRecipient()->getChatId();
    $text = $message?->getBody()?->getText();
}

if ($update->getUpdateType() === UpdateType::message_callback) {
    $callback = $update->getCallback();
    $api->answer($callback->getCallbackId(), notification: $callback->getPayload());
}
```

Long polling подходит для разработки, когда Webhook не настроен. `marker` из ответа передавайте в следующий вызов: так платформа считает предыдущую страницу подтверждённой.

```php
$marker = null;

do {
    $page = $api->getUpdates(limit: 100, timeout: 30, marker: $marker, types: [
        UpdateType::message_created,
    ]);

    foreach ($page->getUpdates() as $update) {
        // обработайте $update
    }

    $marker = $page->getMarker();
} while ($marker !== null);
```

Событие `bot_admin_permissions_changed` доступно через Webhook.

## Чаты, комментарии и файлы

```php
use Kolgaev\Max\Enums\ChatAdminPermission;
use Kolgaev\Max\Enums\SenderAction;
use Kolgaev\Max\Enums\UploadType;

$chat = $api->getChat($chatId);

$api->sendAction($chatId, SenderAction::typing_on);
$api->pinMessage($chatId, $messageId);

$api->addAdmins($chatId, [[
    'user_id' => $userId,
    'permissions' => [
        ChatAdminPermission::write->value,
        ChatAdminPermission::pin_message->value,
    ],
]]);

$uploaded = $api->upload(UploadType::image, __DIR__ . '/photo.jpg');

$api->sendMessage(
    chatId: $chatId,
    attachments: [[
        'type' => 'image',
        'payload' => $uploaded,
    ]],
);
```

`upload()` запрашивает адрес методом `POST /uploads` и отправляет файл полем `data`. Для видео, аудио и файла в ответе обычно есть `token` — его и кладут в `payload`. Изображение передаётся ответом загрузки целиком. Тип `photo` платформа больше не принимает, используйте `image`.

Комментарии к посту в канале:

```php
$comment = $api->sendComment($postId, text: 'Согласен');
$page = $api->getComments($postId, count: 50);
```

Список групповых чатов отдельным методом больше не отдаётся. Идентификаторы приходят в событиях `bot_added` и `bot_started`. С 9 сентября 2026 метод `addMembers()` работает ограниченно.

## Ошибки

Коды 400, 401, 403, 404, 405, 429 и 503 выбрасывают исключение `Kolgaev\Max\Exceptions\HttpException` или его наследника. Текст платформы лежит в `getMessage()`, код вида `not.found` — в `getErrorCode()`.

```php
use Kolgaev\Max\Exceptions\HttpException;

try {
    $api->getChat($chatId);
} catch (HttpException $e) {
    $e->getStatusCode();
    $e->getErrorCode();
    $e->getMessage();
}
```

Часть методов при ошибке отвечает HTTP 200 и телом `success: false`. Их результат — объект `Result`: проверяйте `isOk()`, `getCode()` и `getMessage()`. Так отвечают подписки, редактирование и удаление сообщений, закрепление, действия в чате и управление участниками.

## Справка

- [Методы клиента](docs/methods.md)
- [Документация Bot API](https://dev.max.ru/docs-api/)

Лицензия MIT.
