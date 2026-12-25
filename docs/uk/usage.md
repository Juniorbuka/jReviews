# jReviews — Посібник користувача (Українська)

`jevo/jreviews` — сучасний пакет відгуків і справедливого рейтингу (Wilson score) для **Evolution CMS 3.5+**, побудований напряму на моделі `EvolutionCMS\Models\SiteContent` і Laravel Eloquent без жодної залежності від `DocLister`, `FormLister` чи `MODxAPI`.

## Вимоги

- PHP >= 8.3
- Evolution CMS >= 3.5.7

## Встановлення

Виконайте з директорії `core/` вашого сайту:

```bash
php artisan package:installrequire jevo/jreviews "*"
php artisan vendor:publish --tag=jreviews-config
php artisan vendor:publish --tag=jreviews-assets
php artisan migrate
```

Для локального підключення через path-репозиторій у `core/custom/composer.json`:

```json
{
  "repositories": [
    {
      "type": "path",
      "url": "/path/to/jReviews"
    }
  ]
}
```

Далі виконайте `php artisan package:installrequire jevo/jreviews "@dev"` та `php artisan migrate`.

## Конфігурація

Файл публікується у `core/custom/config/jevo/jreviews.php`:

| Параметр | За замовчуванням | Опис |
|---|---|---|
| `moderation` | `true` | Чи потрібна премодерація в адмінці перед публікацією |
| `min_rate` / `max_rate` | `1` / `5` | Діапазон оцінки в зірках |
| `per_page` | `20` | Кількість відгуків на сторінці фронтенду |
| `manager_per_page` | `25` | Кількість відгуків на сторінці в модулі менеджера |
| `honeypot` | `'website'` | Назва прихованого антибот-поля |
| `min_submit_seconds` | `2` | Мінімальний час між видачею токена і відправкою |
| `token_ttl_seconds` | `7200` | Термін дії одноразового підписаного токена в секундах |
| `block_links` | `true` | Забороняти посилання (`http://`, `https://`, `www.`, `t.me/`) у тексті та імені |
| `dedupe_seconds` | `600` | Захист від дублів однакового тексту для одного ресурсу (`0` = вимкнено) |
| `turnstile` | `['site_key' => '', 'secret_key' => '']` | Опціональна перевірка Cloudflare Turnstile (вмикається при заповненні `secret_key`) |
| `rate_limit` | `5 / 300с` | Обмеження частоти відправки за IP та глобально |
| `allowed_templates` | `[]` | Дозволені ID шаблонів `SiteContent` (порожній масив = усі) |
| `require_email` | `false` | Чи є email обов’язковим при відправці відгуку |
| `manager_permission` | `'edit_document'` | Право менеджера Evo для доступу до модуля |

## Робота через сервіс (`Jevo\JReviews\JReviewsService`)

### 1. Відгуки та рейтинг одного ресурсу

```php
$jReviews = app(\Jevo\JReviews\JReviewsService::class);

$reviews = $jReviews->forResource($resourceId, 15);
$summary = $jReviews->ratingFor($resourceId);
// ['rid' => 42, 'total' => 12, 'rating' => 4.83, 'relrating' => 96.6, 'sorter' => 0.72145]
```

### 2. Пакетне завантаження рейтингів для списку (без N+1)

```php
$doctorIds = $doctors->pluck('id')->all();
$ratings = $jReviews->ratingsForMany($doctorIds);
// Доступ: $ratings[$doctor->id]['rating'] та $ratings[$doctor->id]['total']
```

### 3. Топ ресурсів `SiteContent` за рейтингом (заміна RatingLister)

```php
// Топ-10 опублікованих лікарів (parent = 87, template = 8) за справедливим рейтингом
$topDoctors = $jReviews->topRatedResources(limit: 10, parentId: 87, templateId: 8);

foreach ($topDoctors as $doc) {
    echo $doc->pagetitle . ': ' . $doc->jreviews_rating . ' (' . $doc->jreviews_total . ')';
}
```

### 4. Мікророзмітка Schema.org `AggregateRating`

```php
$aggregateRating = $jReviews->schemaAggregateRating($resourceId);
// Повертає ['@type' => 'AggregateRating', 'ratingValue' => '4.9', 'reviewCount' => 12, ...] або null
```

## Фронтенд-маршрути

| Метод | URL | Ім’я маршруту | Призначення |
|---|---|---|---|
| `GET` | `/jreviews/{rid}/token` | `jReviews.token` | Видача свіжого підписаного токена (сумісно з кешем сторінок) |
| `GET` | `/jreviews/{rid}` | `jReviews.list` | JSON-список опублікованих відгуків і зведення рейтингу |
| `POST` | `/jreviews/{rid}` | `jReviews.submit` | Відправка нового відгуку (AJAX JSON або звичайний POST) |

## Модуль модерації в адмін-панелі

Автоматично реєструється в меню Evolution CMS як **Відгуки** (`tabler-star`):

- Фільтрація за статусом (**Усі**, **На модерації**, **Опубліковані**), за ID ресурсу або пошуком (автор, email, текст, заголовок `SiteContent`).
- Публікація / приховування в один клік, редагування з можливістю додати **Офіційну відповідь**, видалення та масові дії.
- Автоматичний перерахунок рейтингу ресурсу при будь-якій зміні та автоматичне очищення при очищенні кошика (`OnEmptyTrash`).

## Події (сповіщення у Telegram / на Email)

Міграція автоматично реєструє 4 системні події Evolution CMS у таблиці `system_eventnames` (група `jReviews`), а також запускаються відповідні Laravel-події:

| Подія Evolution CMS | Подія Laravel | Коли спрацьовує |
|---|---|---|
| `OnJReviewsCreated` | `jreviews.created` | Одразу після відправки нового відгуку з фронтенду |
| `OnJReviewsPublished` | `jreviews.published` | Коли відгук опубліковано (автоматично або модератором) |
| `OnJReviewsUpdated` | `jreviews.updated` | Після редагування або зміни статусу в адмін-панелі |
| `OnJReviewsDeleted` | `jreviews.deleted` | Після видалення відгуку в адмін-панелі |

У слухач передаються параметри: `review` (`Jevo\JReviews\Models\Review`), `rid` (`int`), `summary` (`array`) та `resource` (`EvolutionCMS\Models\SiteContent` — для `OnJReviewsCreated`).

