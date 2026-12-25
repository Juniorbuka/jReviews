# jReviews for Evolution CMS

Modern Eloquent reviews and Wilson-score fair ratings package built specifically for **[Evolution CMS](https://github.com/evolution-cms/evolution)** (3.5+).

Сучасний пакет відгуків та справедливого рейтингу (Wilson score), створений спеціально для **[Evolution CMS](https://github.com/evolution-cms/evolution)** (3.5+).

- [Full English Documentation](docs/en/usage.md)
- [Повна документація українською](docs/uk/usage.md)

---

## English

Built natively on `EvolutionCMS\Models\SiteContent` and Laravel 12 components — **zero DocLister, FormLister, or MODxAPI dependencies**.

### Key Features

- **Built for [Evolution CMS](https://github.com/evolution-cms/evolution) 3.5+:** Native `SiteContent` Eloquent relations (`Review::resource()`, `ReviewRating::resource()`), Blade Tabler icons, and automatic **Evo UI** (`evolution-cms/evo-ui`) support with clean standalone fallback.
- **Wilson-score fair rating (`sorter`):** Drift-proof recalculation of average rating (`1.00–5.00`), relative percentage (`0–100%`), total count, and Wilson lower bound for fair sorting (`topRatedResources()`).
- **Multi-layer anti-spam protection:** Single-use HMAC-signed tokens (cache-safe via `/jreviews/{rid}/token`), timing check, honeypot, URL blocking, duplicate protection, per-IP/global rate limiting, and optional Cloudflare Turnstile.
- **Events for Telegram / Email notifications:** Registers `OnJReviewsCreated`, `OnJReviewsPublished`, `OnJReviewsUpdated`, and `OnJReviewsDeleted` in Evolution CMS (`system_eventnames`) and also dispatches Laravel events (`jreviews.created`, `jreviews.published`, `jreviews.updated`, `jreviews.deleted`).
- **Manager moderation module:** All / Pending / Published tabs, search by author/email/text/`SiteContent::pagetitle`, resource ID filter, one-click publish toggle, official replies, edit screen, and bulk actions.
- **Automatic cleanup & SEO:** Listens to `evolution.OnEmptyTrash` and provides a ready-to-use `schemaAggregateRating(int $resourceId)` helper for Schema.org JSON-LD.

### Installation

Run from your Evolution CMS `core/` directory:

```bash
php artisan package:installrequire jevo/jreviews "*"
php artisan vendor:publish --tag=jreviews-config
php artisan vendor:publish --tag=jreviews-assets
php artisan migrate
```

### Quick Example (Telegram / Email Notification Plugin)

Attach an Evolution CMS plugin to **`OnJReviewsCreated`** (or listen to Laravel event `jreviews.created`):

```php
// Evolution CMS plugin on OnJReviewsCreated
/** @var \Jevo\JReviews\Models\Review $review */
/** @var \EvolutionCMS\Models\SiteContent|null $resource */
$text = "New review ({$review->rate}/5) for {$resource?->pagetitle}\n"
      . "Author: {$review->name}\n"
      . $review->review;
// Send via Telegram Bot API or Mail::raw(...)
```

---

## Українська

Побудований напряму на моделі `EvolutionCMS\Models\SiteContent` та компонентах Laravel 12 — **без жодних залежностей від DocLister, FormLister чи MODxAPI**.

### Основні можливості

- **Створено спеціально для [Evolution CMS](https://github.com/evolution-cms/evolution) 3.5+:** нативні Eloquent-зв’язки з `SiteContent` (`Review::resource()`, `ReviewRating::resource()`), Blade-іконки Tabler та автоматична підтримка **Evo UI** (`evolution-cms/evo-ui`) з акуратним запасним інтерфейсом.
- **Справедливий рейтинг (Wilson score `sorter`):** точний перерахунок середньої оцінки (`1.00–5.00`), відсоткового рейтингу (`0–100%`), кількості відгуків і сортування за справедливим рейтингом (`topRatedResources()`).
- **Багаторівневий захист від спаму:** одноразовий підписаний HMAC-токен (сумісний із кешем сторінок через `/jreviews/{rid}/token`), перевірка часу заповнення, honeypot, блокування посилань, захист від дублів, rate-limit та опціональний Cloudflare Turnstile.
- **Події для сповіщень у Telegram / на Email:** міграція автоматично реєструє системні події Evolution CMS — `OnJReviewsCreated`, `OnJReviewsPublished`, `OnJReviewsUpdated`, `OnJReviewsDeleted` (група `jReviews`), а також запускаються Laravel-події (`jreviews.created`, `jreviews.published`, `jreviews.updated`, `jreviews.deleted`).
- **Модуль модерації в адмін-панелі:** вкладки Усі / На модерації / Опубліковані, пошук за автором, email, текстом або `SiteContent::pagetitle`, фільтр за ID ресурсу, публікація в один клік, офіційна відповідь, редагування та масові дії.
- **Автоочищення та SEO:** автоматично видаляє відгуки при очищенні кошика (`OnEmptyTrash`) і має готовий хелпер `schemaAggregateRating(int $resourceId)` для Schema.org JSON-LD.

### Встановлення

Виконайте з директорії `core/` вашого сайту на Evolution CMS:

```bash
php artisan package:installrequire jevo/jreviews "*"
php artisan vendor:publish --tag=jreviews-config
php artisan vendor:publish --tag=jreviews-assets
php artisan migrate
```

### Приклад сповіщення (Telegram / Email)

Прив’яжіть плагін Evolution CMS до системної події **`OnJReviewsCreated`** (або підпишіться на Laravel-подію `jreviews.created`):

```php
// Плагін Evolution CMS на подію OnJReviewsCreated
/** @var \Jevo\JReviews\Models\Review $review */
/** @var \EvolutionCMS\Models\SiteContent|null $resource */
$text = "Новий відгук ({$review->rate}/5) для {$resource?->pagetitle}\n"
      . "Автор: {$review->name}\n"
      . $review->review;
// Відправка через Telegram Bot API або Mail::raw(...)
```

---

## License

GPL-3.0-or-later — see [LICENSE](LICENSE).
