# jReviews for Evolution CMS

Modern Eloquent reviews and Wilson-score fair ratings package for **Evolution CMS 3.5+**.

Built natively on `EvolutionCMS\Models\SiteContent` and Laravel 12 components — **zero DocLister, FormLister, or MODxAPI dependencies**.

- [English documentation](docs/en/usage.md)
- [Українська документація](docs/uk/usage.md)

## Features

- **Native `SiteContent` Eloquent models:** `Jevo\JReviews\Models\Review` and `Jevo\JReviews\Models\ReviewRating` with direct `belongsTo(SiteContent::class, 'rid', 'id')` relations.
- **Wilson-score fair rating (`sorter`):** Drift-proof recalculation of average rating (`1.00–5.00`), relative percentage (`0–100%`), review count, and Wilson lower bound for fair sorting (`topRatedResources()`).
- **Secure AJAX & Blade submission:** HMAC-signed anti-bot token (cache-safe via `/jreviews/{rid}/token`), honeypot, per-IP and global rate limiting, and `SiteContent` target verification.
- **Manager moderation module:** Clean Evolution CMS routing module with All / Pending / Published tabs, search by author/email/text/resource title, resource ID filter, one-click publish toggle, official replies, edit screen, and bulk actions.
- **Automatic cleanup:** Listens to `evolution.OnEmptyTrash` to remove reviews and rating rows when `SiteContent` resources are permanently purged.
- **Schema.org ready:** Built-in `schemaAggregateRating(int $resourceId)` helper for JSON-LD `@graph`.
- **Localized:** English (`en`) and Ukrainian (`uk`) interfaces and docs.

## Quick Installation

From the `core/` directory of Evolution CMS:

```bash
php artisan package:installrequire jevo/jreviews "*"
php artisan vendor:publish --tag=jreviews-config
php artisan vendor:publish --tag=jreviews-assets
php artisan migrate
```

## Quick Usage

### Controller (SiteContent)

```php
use Jevo\JReviews\JReviewsService;

$jReviews = app(JReviewsService::class);
$rid = (int) $this->evo->documentIdentifier;

$this->data['reviews'] = $jReviews->forResource($rid, 10);
$this->data['reviewSummary'] = $jReviews->ratingFor($rid);
$this->data['reviewToken'] = $jReviews->issueToken($rid);
$this->data['aggregateRating'] = $jReviews->schemaAggregateRating($rid);
```

### Blade Template

```blade
<link rel="stylesheet" href="/assets/modules/jreviews/jreviews.css">
<script src="/assets/modules/jreviews/jreviews.js" defer></script>

@include('jReviews::frontend.list', [
    'reviews' => $reviews,
    'summary' => $reviewSummary,
])

@include('jReviews::frontend.form', [
    'rid' => $id,
    'token' => $reviewToken,
])
```

## License

GPL-3.0-or-later
