# jReviews — Usage Guide (English)

`jevo/jreviews` is a modern replacement for legacy DocLister/FormLister review modules in **Evolution CMS 3.5+**, built directly on `EvolutionCMS\Models\SiteContent` and Laravel Eloquent.

## Requirements

- PHP >= 8.3
- Evolution CMS >= 3.5.7

## Installation

Run from your site's `core/` directory:

```bash
php artisan package:installrequire jevo/jreviews "*"
php artisan vendor:publish --tag=jreviews-config
php artisan vendor:publish --tag=jreviews-assets
php artisan migrate
```

For local development using a Composer path repository in `core/custom/composer.json`:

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

Then run `php artisan package:installrequire jevo/jreviews "@dev"` and `php artisan migrate`.

## Configuration

Published to `core/custom/config/jevo/jreviews.php`:

| Key | Default | Description |
|---|---|---|
| `moderation` | `true` | Require manager approval before reviews appear publicly |
| `min_rate` / `max_rate` | `1` / `5` | Star rating bounds |
| `per_page` | `20` | Default frontend pagination size |
| `manager_per_page` | `25` | Reviews per page in the Manager module |
| `honeypot` | `'website'` | Hidden anti-bot field name |
| `min_submit_seconds` | `2` | Minimum seconds between token issuance and submit |
| `token_ttl_seconds` | `7200` | Signed single-use token lifetime in seconds |
| `block_links` | `true` | Reject reviews/names containing URLs (`http://`, `https://`, `www.`, `t.me/`) |
| `dedupe_seconds` | `600` | Reject identical review text for the same resource within this window (`0` = off) |
| `turnstile` | `['site_key' => '', 'secret_key' => '']` | Optional Cloudflare Turnstile verification (active when `secret_key` is set) |
| `rate_limit` | `5 / 300s` | Per-IP and global submission throttling |
| `allowed_templates` | `[]` | Restrict reviews to specific `SiteContent` template IDs (empty = all) |
| `require_email` | `false` | Require author email on frontend submissions |
| `manager_permission` | `'edit_document'` | Evo manager permission required for moderation |

## Service API (`Jevo\JReviews\JReviewsService`)

### 1. Reviews & rating for a resource

```php
$jReviews = app(\Jevo\JReviews\JReviewsService::class);

$reviews = $jReviews->forResource($resourceId, 15);
$summary = $jReviews->ratingFor($resourceId);
// ['rid' => 42, 'total' => 12, 'rating' => 4.83, 'relrating' => 96.6, 'sorter' => 0.72145]
```

### 2. Batch-loading ratings (zero N+1)

```php
$doctorIds = $doctors->pluck('id')->all();
$ratings = $jReviews->ratingsForMany($doctorIds);
// Access via $ratings[$doctor->id]['rating'] and $ratings[$doctor->id]['total']
```

### 3. Top-rated `SiteContent` resources (replaces RatingLister)

```php
// Top 10 published doctors (parent = 87, template = 8) ordered by fair Wilson-score rating
$topDoctors = $jReviews->topRatedResources(limit: 10, parentId: 87, templateId: 8);

foreach ($topDoctors as $doc) {
    // Standard SiteContent model + jreviews_rating, jreviews_total, jreviews_sorter
    echo $doc->pagetitle . ': ' . $doc->jreviews_rating . ' (' . $doc->jreviews_total . ')';
}
```

### 4. Schema.org `AggregateRating`

```php
$aggregateRating = $jReviews->schemaAggregateRating($resourceId);
// Returns ['@type' => 'AggregateRating', 'ratingValue' => '4.9', 'reviewCount' => 12, ...] or null
```

## Frontend Routes

| Method | URL | Route Name | Purpose |
|---|---|---|---|
| `GET` | `/jreviews/{rid}/token` | `jReviews.token` | Issues a fresh signed token (cache-safe) |
| `GET` | `/jreviews/{rid}` | `jReviews.list` | Paginated JSON list of active reviews + summary |
| `POST` | `/jreviews/{rid}` | `jReviews.submit` | Submits a review (AJAX JSON or standard POST) |

## Manager Moderation Module

Automatically registered in the Evolution CMS Manager sidebar under **Reviews** (`tabler-star`):

- Filter by status (**All**, **Pending moderation**, **Published**), resource ID, or search query (author, email, text, or `SiteContent` page title).
- One-click **Publish / Unpublish**, **Edit** (including adding an **Official reply**), **Delete**, and **Bulk actions**.
- Every status, rating, or deletion change automatically recalculates the resource's Wilson-score rating from active reviews.

## Events (Telegram / Email Notifications)

The migration registers 4 Evolution CMS system events in `system_eventnames` (group `jReviews`) and dispatches matching Laravel events:

| Evolution CMS Event | Laravel Event | When it fires |
|---|---|---|
| `OnJReviewsCreated` | `jreviews.created` | Immediately after a visitor submits a new review |
| `OnJReviewsPublished` | `jreviews.published` | When a review is published (auto-published or approved in Manager) |
| `OnJReviewsUpdated` | `jreviews.updated` | When a review is edited or toggled in Manager |
| `OnJReviewsDeleted` | `jreviews.deleted` | When a review is deleted in Manager |

Payload passed to listeners: `review` (`Jevo\JReviews\Models\Review`), `rid` (`int`), `summary` (`array`), and `resource` (`EvolutionCMS\Models\SiteContent`, included on `OnJReviewsCreated`).

