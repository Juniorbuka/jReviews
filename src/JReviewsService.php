<?php

namespace Jevo\JReviews;

use EvolutionCMS\Models\SiteContent;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Jevo\JReviews\Models\Review;
use Jevo\JReviews\Models\ReviewRating;
use Symfony\Component\HttpKernel\Exception\HttpException;

class JReviewsService
{
    /**
     * Positive weight per 0..5 star rating (matches classic Wilson-score mapping).
     *
     * @var array<int, float>
     */
    private const POSITIVE_WEIGHTS = [
        0 => 0.0,
        1 => 0.0,
        2 => 0.25,
        3 => 0.50,
        4 => 0.75,
        5 => 1.0,
    ];

    /**
     * Issue a signed anti-bot submission token bound to a resource ID.
     */
    public function issueToken(int $resourceId): string
    {
        $tokenId = $this->uuidV4();
        $issuedAt = time();
        $signature = hash_hmac('sha256', $this->tokenPayload($resourceId, $tokenId, $issuedAt), $this->applicationKey());

        return $tokenId . '.' . $issuedAt . '.' . $signature;
    }

    /**
     * Validate and store a frontend review submission for a SiteContent resource.
     *
     * @param array<string, mixed> $input
     */
    public function submit(int $resourceId, array $input, string $ip): Review
    {
        $resource = $this->findReviewableResource($resourceId);
        if (!$resource) {
            throw new HttpException(404, __('jReviews::frontend.error_resource_not_found'));
        }

        $this->enforceRateLimits($resourceId, $ip);
        $this->enforceHoneypot($input);
        $this->enforceTurnstile($input, $ip);
        $tokenId = $this->validateToken($resourceId, $input);

        $minRate = max(1, (int) config('jevo.jreviews.min_rate', 1));
        $maxRate = max($minRate, (int) config('jevo.jreviews.max_rate', 5));
        $emailRule = config('jevo.jreviews.require_email', false)
            ? ['required', 'email', 'max:160']
            : ['nullable', 'email', 'max:160'];

        $validator = Validator::make($input, [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => $emailRule,
            'review' => ['required', 'string', 'min:5', 'max:5000'],
            'rate' => ['required', 'integer', 'min:' . $minRate, 'max:' . $maxRate],
        ], [
            'name.required' => __('jReviews::frontend.error_name_required'),
            'name.min' => __('jReviews::frontend.error_name_min'),
            'email.required' => __('jReviews::frontend.error_email_required'),
            'email.email' => __('jReviews::frontend.error_email_invalid'),
            'review.required' => __('jReviews::frontend.error_review_required'),
            'review.min' => __('jReviews::frontend.error_review_min'),
            'rate.required' => __('jReviews::frontend.error_rate_invalid'),
            'rate.min' => __('jReviews::frontend.error_rate_invalid'),
            'rate.max' => __('jReviews::frontend.error_rate_invalid'),
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $validated = $validator->validated();
        $cleanName = trim((string) $validated['name']);
        $cleanReview = trim((string) $validated['review']);

        $this->enforceNoLinks($cleanName, $cleanReview);
        $this->enforceNoDuplicate($resource->id, $cleanReview);
        $this->consumeToken($tokenId);

        $autoPublish = !(bool) config('jevo.jreviews.moderation', true);

        $review = Review::create([
            'rid' => $resource->id,
            'name' => $cleanName,
            'email' => isset($validated['email']) && trim((string) $validated['email']) !== ''
                ? trim((string) $validated['email'])
                : null,
            'review' => $cleanReview,
            'rate' => (int) $validated['rate'],
            'active' => $autoPublish,
            'ip_hash' => $ip !== '' ? hash('sha256', $ip . '|' . $this->applicationKey()) : null,
        ]);

        if ($autoPublish) {
            $this->recalculateRating($resource->id);
        }

        $payload = [
            'review' => $review,
            'resource' => $resource,
            'rid' => $resource->id,
            'summary' => $this->ratingFor($resource->id),
        ];

        $this->dispatchReviewEvent('OnJReviewsCreated', 'jreviews.created', $payload);
        if ($autoPublish) {
            $this->dispatchReviewEvent('OnJReviewsPublished', 'jreviews.published', $payload);
        }

        return $review;
    }

    /**
     * Get paginated reviews for a SiteContent resource.
     */
    public function forResource(int $resourceId, ?int $perPage = null, bool $onlyActive = true): LengthAwarePaginator
    {
        $limit = max(1, $perPage ?? (int) config('jevo.jreviews.per_page', 20));
        $query = Review::query()->forResource($resourceId);

        if ($onlyActive) {
            $query->active();
        }

        return $query->orderByDesc('created_at')->orderByDesc('id')->paginate($limit);
    }

    /**
     * Get rating summary for a single SiteContent resource.
     *
     * @return array{rid: int, total: int, rating: float, relrating: float, sorter: float}
     */
    public function ratingFor(int $resourceId): array
    {
        $row = ReviewRating::find($resourceId);
        if (!$row) {
            return [
                'rid' => $resourceId,
                'total' => 0,
                'rating' => 0.0,
                'relrating' => 0.0,
                'sorter' => 0.0,
            ];
        }

        return [
            'rid' => $resourceId,
            'total' => $row->total,
            'rating' => round($row->rating, 2),
            'relrating' => $row->relrating,
            'sorter' => round($row->sorter, 6),
        ];
    }

    /**
     * Batch-load ratings for multiple SiteContent IDs (prevents N+1 queries).
     *
     * @param array<int, int|string> $resourceIds
     * @return Collection<int, array{rid: int, total: int, rating: float, relrating: float, sorter: float}>
     */
    public function ratingsForMany(array $resourceIds): Collection
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $resourceIds))));
        if ($ids === []) {
            return collect();
        }

        $rows = ReviewRating::query()->whereIn('rid', $ids)->get()->keyBy('rid');

        return collect($ids)->mapWithKeys(static function (int $id) use ($rows): array {
            /** @var ReviewRating|null $row */
            $row = $rows->get($id);

            return [
                $id => [
                    'rid' => $id,
                    'total' => $row ? $row->total : 0,
                    'rating' => $row ? round($row->rating, 2) : 0.0,
                    'relrating' => $row ? $row->relrating : 0.0,
                    'sorter' => $row ? round($row->sorter, 6) : 0.0,
                ],
            ];
        });
    }

    /**
     * Query top-rated SiteContent resources ordered by Wilson-score fair rating (replaces RatingLister).
     *
     * @return Collection<int, SiteContent>
     */
    public function topRatedResources(
        int $limit = 10,
        ?int $parentId = null,
        ?int $templateId = null
    ): Collection {
        $contentTable = (new SiteContent())->getTable();
        $ratingTable = (new ReviewRating())->getTable();

        $query = SiteContent::query()
            ->select([
                $contentTable . '.*',
                $ratingTable . '.rating as jreviews_rating',
                $ratingTable . '.total as jreviews_total',
                $ratingTable . '.sorter as jreviews_sorter',
            ])
            ->join($ratingTable, $contentTable . '.id', '=', $ratingTable . '.rid')
            ->where($contentTable . '.published', 1)
            ->where($contentTable . '.deleted', 0)
            ->where($ratingTable . '.total', '>', 0)
            ->orderByDesc($ratingTable . '.sorter')
            ->orderByDesc($ratingTable . '.total')
            ->limit(max(1, $limit));

        if ($parentId !== null) {
            $query->where($contentTable . '.parent', $parentId);
        }
        if ($templateId !== null) {
            $query->where($contentTable . '.template', $templateId);
        }

        return $query->get();
    }

    /**
     * Build a ready-to-embed Schema.org AggregateRating node (or null when no active reviews exist).
     *
     * @return array<string, mixed>|null
     */
    public function schemaAggregateRating(int $resourceId): ?array
    {
        $summary = $this->ratingFor($resourceId);
        if ($summary['total'] < 1 || $summary['rating'] <= 0) {
            return null;
        }

        return [
            '@type' => 'AggregateRating',
            'ratingValue' => number_format($summary['rating'], 1, '.', ''),
            'reviewCount' => $summary['total'],
            'bestRating' => (int) config('jevo.jreviews.max_rate', 5),
            'worstRating' => (int) config('jevo.jreviews.min_rate', 1),
        ];
    }

    /**
     * Update a review from the Manager and recalculate resource rating if needed.
     *
     * @param array<string, mixed> $data
     */
    public function updateReview(Review $review, array $data): Review
    {
        $oldRid = $review->rid;
        $wasActive = (bool) $review->active;

        $review->fill([
            'rid' => isset($data['rid']) ? (int) $data['rid'] : $review->rid,
            'name' => trim((string) ($data['name'] ?? $review->name)),
            'email' => isset($data['email']) && trim((string) $data['email']) !== ''
                ? trim((string) $data['email'])
                : null,
            'review' => trim((string) ($data['review'] ?? $review->review)),
            'reply' => isset($data['reply']) && trim((string) $data['reply']) !== ''
                ? trim((string) $data['reply'])
                : null,
            'rate' => (int) ($data['rate'] ?? $review->rate),
            'active' => (bool) ($data['active'] ?? false),
        ]);
        $review->save();

        $this->recalculateRating($review->rid);
        if ($oldRid !== $review->rid) {
            $this->recalculateRating($oldRid);
        }

        $fresh = $review->fresh() ?? $review;
        $payload = [
            'review' => $fresh,
            'rid' => $fresh->rid,
            'summary' => $this->ratingFor($fresh->rid),
        ];
        $this->dispatchReviewEvent('OnJReviewsUpdated', 'jreviews.updated', $payload);
        if (!$wasActive && $fresh->active) {
            $this->dispatchReviewEvent('OnJReviewsPublished', 'jreviews.published', $payload);
        }

        return $fresh;
    }

    /**
     * Toggle active/published state of a review and recalculate resource rating.
     */
    public function toggleActive(Review $review): Review
    {
        $review->active = !$review->active;
        $review->save();

        $this->recalculateRating($review->rid);

        $payload = [
            'review' => $review,
            'rid' => $review->rid,
            'summary' => $this->ratingFor($review->rid),
        ];
        $this->dispatchReviewEvent('OnJReviewsUpdated', 'jreviews.updated', $payload);
        if ($review->active) {
            $this->dispatchReviewEvent('OnJReviewsPublished', 'jreviews.published', $payload);
        }

        return $review;
    }

    /**
     * Delete a single review and recalculate its resource rating.
     */
    public function deleteReview(Review $review): void
    {
        $rid = $review->rid;
        $snapshot = clone $review;
        $review->delete();
        $this->recalculateRating($rid);

        $this->dispatchReviewEvent('OnJReviewsDeleted', 'jreviews.deleted', [
            'review' => $snapshot,
            'rid' => $rid,
            'summary' => $this->ratingFor($rid),
        ]);
    }

    /**
     * Delete all reviews and rating summaries for purged SiteContent IDs (OnEmptyTrash).
     *
     * @param array<int, int|string> $resourceIds
     */
    public function deleteByResourceIds(array $resourceIds): void
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $resourceIds))));
        if ($ids === []) {
            return;
        }

        DB::transaction(static function () use ($ids): void {
            Review::query()->whereIn('rid', $ids)->delete();
            ReviewRating::query()->whereIn('rid', $ids)->delete();
        });
    }

    /**
     * Drift-proof recalculation of positive/negative totals, 1..5 rating, and Wilson-score sorter.
     */
    public function recalculateRating(int $resourceId): ?ReviewRating
    {
        if ($resourceId <= 0) {
            return null;
        }

        $rates = Review::query()
            ->forResource($resourceId)
            ->active()
            ->pluck('rate');

        $total = $rates->count();
        if ($total === 0) {
            ReviewRating::query()->where('rid', $resourceId)->delete();

            return null;
        }

        $positive = 0.0;
        $negative = 0.0;
        foreach ($rates as $rate) {
            $clamped = max(0, min(5, (int) $rate));
            $p = self::POSITIVE_WEIGHTS[$clamped] ?? 0.0;
            $positive += $p;
            $negative += (1.0 - $p);
        }

        $n = $positive + $negative;
        if ($n <= 0.0) {
            $sorter = 0.0;
            $rating = 0.0;
        } else {
            // Wilson score lower bound (z = 1.96, z^2 = 3.8416)
            $z2 = 3.8416;
            $phat = $positive / $n;
            $sorter = ($phat + ($z2 / (2.0 * $n)) - 1.96 * sqrt(($phat * (1.0 - $phat) + ($z2 / (4.0 * $n))) / $n))
                / (1.0 + ($z2 / $n));
            $rating = ($phat * 4.0) + 1.0;
        }

        return ReviewRating::updateOrCreate(
            ['rid' => $resourceId],
            [
                'positive' => round($positive, 2),
                'negative' => round($negative, 2),
                'sorter' => round(max(0.0, $sorter), 6),
                'rating' => round(max(1.0, min(5.0, $rating)), 2),
                'total' => $total,
                'updated_at' => now(),
            ]
        );
    }

    protected function findReviewableResource(int $resourceId): ?SiteContent
    {
        if ($resourceId <= 0) {
            return null;
        }

        $query = SiteContent::query()
            ->select(['id', 'pagetitle', 'template', 'published', 'deleted'])
            ->where('id', $resourceId)
            ->where('published', 1)
            ->where('deleted', 0);

        $allowedTemplates = array_values(array_filter(array_map('intval', (array) config('jevo.jreviews.allowed_templates', []))));
        if ($allowedTemplates !== []) {
            $query->whereIn('template', $allowedTemplates);
        }

        return $query->first();
    }

    protected function enforceRateLimits(int $resourceId, string $ip): void
    {
        $ipHash = hash('sha256', $ip !== '' ? $ip : 'unknown');
        $limitKey = 'jreviews:ip:' . $resourceId . ':' . $ipHash;
        $maxAttempts = max(1, (int) config('jevo.jreviews.rate_limit.attempts', 5));
        $decaySeconds = max(60, (int) config('jevo.jreviews.rate_limit.decay_seconds', 300));

        if (RateLimiter::tooManyAttempts($limitKey, $maxAttempts)) {
            throw new HttpException(429, __('jReviews::frontend.error_rate_limit'));
        }
        RateLimiter::hit($limitKey, $decaySeconds);

        $globalMax = (int) config('jevo.jreviews.rate_limit.global_attempts', 120);
        if ($globalMax > 0) {
            $globalKey = 'jreviews:global';
            $globalDecay = max(60, (int) config('jevo.jreviews.rate_limit.global_decay_seconds', 60));
            if (RateLimiter::tooManyAttempts($globalKey, $globalMax)) {
                throw new HttpException(429, __('jReviews::frontend.error_rate_limit'));
            }
            RateLimiter::hit($globalKey, $globalDecay);
        }
    }

    /**
     * @param array<string, mixed> $input
     */
    protected function enforceHoneypot(array $input): void
    {
        $honeypot = (string) config('jevo.jreviews.honeypot', 'website');
        if ($honeypot === '') {
            return;
        }

        if (isset($input[$honeypot]) && (!is_scalar($input[$honeypot]) || trim((string) $input[$honeypot]) !== '')) {
            throw new HttpException(422, __('jReviews::frontend.error_invalid_submission'));
        }
    }

    /**
     * Validate HMAC signature, age window, and single-use status of the submission token.
     *
     * @param array<string, mixed> $input
     */
    protected function validateToken(int $resourceId, array $input): string
    {
        $token = $input['_jreviews_token'] ?? null;
        if (
            !is_string($token)
            || !preg_match('/^([0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12})\.([0-9]{10})\.([a-f0-9]{64})$/i', $token, $m)
        ) {
            throw new HttpException(422, __('jReviews::frontend.error_invalid_token'));
        }

        $tokenId = strtolower($m[1]);
        $issuedAt = (int) $m[2];
        $signature = strtolower($m[3]);
        $expected = hash_hmac('sha256', $this->tokenPayload($resourceId, $tokenId, $issuedAt), $this->applicationKey());

        if (!hash_equals($expected, $signature)) {
            throw new HttpException(422, __('jReviews::frontend.error_invalid_token'));
        }

        $age = time() - $issuedAt;
        $minAge = max(0, (int) config('jevo.jreviews.min_submit_seconds', 2));
        $maxAge = max(60, (int) config('jevo.jreviews.token_ttl_seconds', 7200));

        if ($age < $minAge || $age > $maxAge) {
            throw new HttpException(422, __('jReviews::frontend.error_invalid_token'));
        }

        if (Cache::has('jreviews:used_token:' . $tokenId)) {
            throw new HttpException(422, __('jReviews::frontend.error_invalid_token'));
        }

        return $tokenId;
    }

    protected function consumeToken(string $tokenId): void
    {
        $maxAge = max(60, (int) config('jevo.jreviews.token_ttl_seconds', 7200));
        if (!Cache::add('jreviews:used_token:' . $tokenId, 1, $maxAge)) {
            throw new HttpException(422, __('jReviews::frontend.error_invalid_token'));
        }
    }

    protected function enforceNoLinks(string $name, string $review): void
    {
        if (!(bool) config('jevo.jreviews.block_links', true)) {
            return;
        }

        $pattern = '/(?:https?:\/\/|www\.|t\.me\/|bit\.ly\/|tinyurl\.com\/)/iu';
        if (preg_match($pattern, $name) === 1 || preg_match($pattern, $review) === 1) {
            throw new HttpException(422, __('jReviews::frontend.error_links_not_allowed'));
        }
    }

    protected function enforceNoDuplicate(int $resourceId, string $review): void
    {
        $ttl = (int) config('jevo.jreviews.dedupe_seconds', 600);
        if ($ttl <= 0) {
            return;
        }

        $normalized = mb_strtolower((string) preg_replace('/\s+/u', ' ', trim($review)), 'UTF-8');
        $key = 'jreviews:dedupe:' . hash('sha256', $resourceId . '|' . $normalized);

        if (!Cache::add($key, 1, $ttl)) {
            throw new HttpException(422, __('jReviews::frontend.error_duplicate_review'));
        }
    }

    /**
     * @param array<string, mixed> $input
     */
    protected function enforceTurnstile(array $input, string $ip): void
    {
        $secret = trim((string) config('jevo.jreviews.turnstile.secret_key', ''));
        if ($secret === '') {
            return;
        }

        $responseToken = trim((string) ($input['cf-turnstile-response'] ?? ''));
        if ($responseToken === '') {
            throw new HttpException(422, __('jReviews::frontend.error_captcha_failed'));
        }

        try {
            $res = Http::asForm()
                ->timeout(5)
                ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                    'secret' => $secret,
                    'response' => $responseToken,
                    'remoteip' => $ip,
                ]);

            if (!$res->ok() || !$res->json('success')) {
                throw new HttpException(422, __('jReviews::frontend.error_captcha_failed'));
            }
        } catch (HttpException $e) {
            throw $e;
        } catch (\Throwable) {
            throw new HttpException(422, __('jReviews::frontend.error_captcha_failed'));
        }
    }

    /**
     * Dispatch both an Evolution CMS system event (for Manager plugins) and a Laravel event.
     *
     * @param array<string, mixed> $payload
     */
    protected function dispatchReviewEvent(string $evoEvent, string $laravelEvent, array $payload): void
    {
        Event::dispatch($laravelEvent, [$payload]);

        if (function_exists('evo')) {
            try {
                evo()->invokeEvent($evoEvent, $payload);
            } catch (\Throwable) {
                // Keep review persistence resilient if an external plugin listener throws.
            }
        }
    }

    protected function tokenPayload(int $resourceId, string $tokenId, int $issuedAt): string
    {
        return 'jreviews:' . $resourceId . ':' . $tokenId . ':' . $issuedAt;
    }

    protected function applicationKey(): string
    {
        $key = (string) config('app.key', '');
        if ($key !== '') {
            return $key;
        }

        return (string) (evo()->getConfig('site_id') ?: 'jreviews-default-key');
    }

    protected function uuidV4(): string
    {
        $bytes = random_bytes(16);
        $bytes[6] = chr((ord($bytes[6]) & 0x0f) | 0x40);
        $bytes[8] = chr((ord($bytes[8]) & 0x3f) | 0x80);

        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($bytes), 4));
    }
}
