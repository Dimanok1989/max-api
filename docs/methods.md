# Методы клиента

Все методы доступны у `Kolgaev\Max\Api`. Токен передаётся в конструктор и уходит заголовком `Authorization` на `https://platform-api2.max.ru`.

Именованные аргументы удобны там, где у метода много необязательных параметров. Объекты ответа одновременно являются коллекциями: поле можно прочитать геттером или методом `get()`.

Официальное описание параметров: [dev.max.ru/docs-api](https://dev.max.ru/docs-api/).

## Бот

| Метод | Запрос | Результат |
| --- | --- | --- |
| `getMe()` | `GET /me` | `BotInfo` |
| `editCommands(array $commands)` | `PATCH /me/commands` | `BotCommand[]` |

`editCommands()` заменяет весь список команд. Пустой массив очищает его. Элемент списка — массив или `BotCommand` с полями `name` (1–64 символа) и `description` (до 128 символов).

## Сообщения

| Метод | Запрос | Результат |
| --- | --- | --- |
| `sendMessage(?int $userId, ?int $chatId, ?string $text, ?array $attachments, ?NewMessageLink $link, bool $notify = true, ?TextFormat $format, ?bool $disableLinkPreview)` | `POST /messages` | `Message` |
| `getMessage(string $messageId)` | `GET /messages/{messageId}` | `Message` |
| `getMessages(?int $chatId, ?array $messageIds, ?int $from, ?int $to, ?int $count, ?int $before, ?int $after)` | `GET /messages` | коллекция `Message` |
| `editMessage(string $messageId, ?string $text, ?array $attachments, ?NewMessageLink $link, bool $notify = true, ?TextFormat $format)` | `PUT /messages` | `Result` |
| `deleteMessage(string $messageId)` | `DELETE /messages` | `Result` |
| `answer(string $callbackId, ?NewMessageBody $message, ?string $notification, ?bool $disableLinkPreview)` | `POST /answers` | `Result` |
| `getVideo(string $videoToken)` | `GET /videos/{videoToken}` | `VideoAttachmentDetails` |

Укажите `userId` или `chatId`. Текст — до 4000 символов. `notify: false` отключает уведомление в диалоге и групповом чате; для канала платформа требует уведомление.

`disableLinkPreview: true` отключает превью ссылок.

`getMessages()` отдаёт сообщения от новых к старым. `count` — от 1 до 100. Для интервала используйте `before` и `after` (Unix-время в миллисекундах). Параметры `from` и `to` оставлены для совместимости.

В `editMessage()` поле `attachments` уходит в запрос как массив. Пустой список удаляет вложения, поэтому для сохранения передайте их текущий состав.

`answer()` вызывается после нажатия callback-кнопки. `message` меняет исходное сообщение, `notification` показывает одноразовое уведомление.

## Вложения

Элемент `attachments` — массив с ключами `type` и `payload`:

| `type` | Назначение |
| --- | --- |
| `image` | Изображение. В `payload` кладётся ответ `upload()` |
| `video`, `audio`, `file` | Медиа и файл. В `payload` передаётся `token` |
| `sticker` | Стикер, в `payload` есть `code` |
| `contact` | Контакт |
| `share` | Превью внешней ссылки |
| `location` | Широта и долгота на самом вложении |
| `inline_keyboard` | Кнопки в `payload.buttons` |

Типы кнопок: `callback`, `link`, `message`, `request_contact`, `request_geo_location`, `open_app`, `clipboard`.

У прочитанного `Attachment` метод `getPayload()` возвращает объект по типу вложения. Для геопозиции используйте `getLatitude()` и `getLongitude()`.

## Комментарии

Комментарии относятся к посту канала. Вложения в них не отправляются. Ответ на комментарий возможен только с типом связи `reply`.

| Метод | Запрос | Результат |
| --- | --- | --- |
| `getComments(string $messageId, ?array $commentIds, ?int $before, ?int $after, ?int $count)` | `GET /messages/{messageId}/comments` | `CommentMessageList` |
| `getComment(string $messageId, string $commentId)` | `GET /messages/{messageId}/comments/{commentId}` | `CommentMessage` |
| `sendComment(string $messageId, ?string $text, ?NewMessageLink $link, ?TextFormat $format, ?bool $disableLinkPreview)` | `POST /messages/{messageId}/comments` | `CommentMessage` |
| `editComment(string $messageId, string $commentId, ?string $text, ?NewMessageLink $link, ?TextFormat $format)` | `PUT /messages/{messageId}/comments` | `Result` |
| `deleteComment(string $messageId, string $commentId)` | `DELETE /messages/{messageId}/comments` | `Result` |

`$messageId` — идентификатор поста. Список идёт от новых комментариев к старым, `count` — от 1 до 100.

## Чаты

| Метод | Запрос | Результат |
| --- | --- | --- |
| `getChat(int $chatId)` | `GET /chats/{chatId}` | `Chat` |
| `editChat(int $chatId, ?string $title, ?string $description, PhotoAttachmentRequestPayload\|array\|null $icon, ?string $pin, ?bool $notify)` | `PATCH /chats/{chatId}` | `Chat` |
| `sendAction(int $chatId, SenderAction\|string $action)` | `POST /chats/{chatId}/actions` | `Result` |
| `getPinnedMessage(int $chatId)` | `GET /chats/{chatId}/pin` | `?Message` |
| `pinMessage(int $chatId, string $messageId, ?bool $notify)` | `PUT /chats/{chatId}/pin` | `Result` |
| `unpinMessage(int $chatId)` | `DELETE /chats/{chatId}/pin` | `Result` |
| `getMembership(int $chatId)` | `GET /chats/{chatId}/members/me` | `ChatMember` |
| `leaveChat(int $chatId)` | `DELETE /chats/{chatId}/members/me` | `Result` |
| `getAdmins(int $chatId)` | `GET /chats/{chatId}/members/admins` | `ChatMembersList` |
| `addAdmins(int $chatId, array $admins)` | `POST /chats/{chatId}/members/admins` | `Result` |
| `removeAdmin(int $chatId, int $userId)` | `DELETE /chats/{chatId}/members/admins/{userId}` | `Result` |
| `getMembers(int $chatId, ?array $userIds, ?int $marker, ?int $count)` | `GET /chats/{chatId}/members` | `ChatMembersList` |
| `addMembers(int $chatId, array $userIds)` | `POST /chats/{chatId}/members` | `ModifyMembersResult` |
| `removeMember(int $chatId, int $userId, ?bool $block)` | `DELETE /chats/{chatId}/members` | `Result` |

`editChat()` меняет название (1–200 символов) и описание (до 16 000 символов). Пустая строка в описании удаляет его.

`SenderAction`: `typing_on`, `sending_photo`, `sending_video`, `sending_audio`, `sending_file`, `mark_seen`.

В `addAdmins()` каждый элемент содержит `user_id`, `permissions` и необязательный `alias`. Права можно передать строкой или перечислением `ChatAdminPermission`.

`getMembers()` возвращает до 100 участников. Если передан `userIds`, платформа игнорирует `count` и `marker`. Следующая страница читается через `getMarker()`.

`addMembers()` принимает не больше 100 идентификаторов. С 9 сентября 2026 платформа ограничивает этот метод. Пользователи, которых добавить не удалось, лежат в `getFailedUserIds()` и `getFailedUserDetails()`. `removeMember()` с `block: true` блокирует участника в чате со ссылкой.

Метода списка всех чатов в API больше нет.

## Подписки и обновления

| Метод | Запрос | Результат |
| --- | --- | --- |
| `getSubscriptions()` | `GET /subscriptions` | `Subscriptions` |
| `setSubscription(string $url, array $updateTypes = [], ?string $secret = null)` | `POST /subscriptions` | `Result` |
| `deleteSubscription(string $url)` | `DELETE /subscriptions` | `Result` |
| `getUpdates(int $limit = 100, ?int $timeout, ?int $marker, array $types = [])` | `GET /updates` | `Updates` |

Типы в `setSubscription()` и `getUpdates()` — значения или элементы `UpdateType`. Пустой список не фильтрует события.

`getUpdates()`: `limit` до 1000, `timeout` до 90 секунд. Для продакшена платформа рекомендует Webhook. Одновременно с активной подпиской long polling не работает.

`UpdateType`:

- `message_created`, `message_edited`, `message_removed`, `message_callback`
- `comment_created`, `comment_edited`, `comment_removed`
- `bot_added`, `bot_removed`, `bot_started`, `bot_stopped`
- `user_added`, `user_removed`
- `chat_title_changed`, `bot_admin_permissions_changed`
- `dialog_muted`, `dialog_unmuted`, `dialog_cleared`, `dialog_removed`

У `Update` общие поля читаются так: `getUpdateType()`, `getTimestamp()`, `getMessage()`, `getCallback()`, `getUser()`, `getChatId()`, `getPayload()`, `getUserLocale()`. Остальные геттеры соответствуют конкретному событию: `getMessageId()`, `getPostId()`, `getTitle()`, `getIsChannel()`, `getInviterId()`, `getAdminId()`, `getMutedUntil()`, `getBotId()`, `getIsAdmin()`, `getPermissions()`.

## Загрузка файлов

| Метод | Запрос | Результат |
| --- | --- | --- |
| `getUploadUrl(UploadType\|string $type)` | `POST /uploads` | `UploadEndpoint` |
| `upload(UploadType\|string $type, string $path, ?string $filename)` | `POST /uploads`, затем загрузка файла | `array` |

`UploadType`: `image`, `video`, `audio`, `file`.

Ограничения платформы: изображение до 50 МБ и 7680×7680, видео до 250 МБ, аудио до 256 МБ и 60 минут, файл до 4 ГБ. За один запрос загружается один файл.

## Ошибки

| HTTP | Исключение |
| --- | --- |
| 400 | `BadRequestException` |
| 401 | `UnauthorizedException` |
| 403 | `ForbiddenException` |
| 404 | `NotFoundException` |
| 405 | `MethodNotAllowedException` |
| 429 | `TooManyRequestsException` |
| 503 | `ServiceUnavailableException` |
| прочие | `UndefinedException` |

У исключения есть `getStatusCode()`, `getErrorCode()` и `getMessage()`.

Методы, которые при ошибке возвращают HTTP 200 и `success: false`, отдают `Result` и исключение не бросают: `editMessage`, `deleteMessage`, `answer`, подписки, закрепление, действия чата и изменение участников. Код ошибки читается через `getCode()`.
