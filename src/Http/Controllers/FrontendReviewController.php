<?php

namespace Jevo\JReviews\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Jevo\JReviews\JReviewsService;
use Symfony\Component\HttpKernel\Exception\HttpException;

class FrontendReviewController
{
    public function __construct(
        private readonly JReviewsService $reviews
    ) {
    }

    public function token(int $rid): JsonResponse
    {
        return response()->json([
            'token' => $this->reviews->issueToken($rid),
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }

    public function index(Request $request, int $rid): JsonResponse
    {
        $perPage = min(50, max(1, (int) $request->query('per_page', (int) config('jevo.jreviews.per_page', 20))));
        $paginator = $this->reviews->forResource($rid, $perPage, true);
        $summary = $this->reviews->ratingFor($rid);

        return response()->json([
            'summary' => $summary,
            'items' => collect($paginator->items())->map(static fn ($item): array => [
                'id' => $item->id,
                'rid' => $item->rid,
                'name' => $item->name,
                'review' => $item->review,
                'reply' => $item->reply,
                'rate' => $item->rate,
                'relrating' => $item->relrating,
                'created_at' => $item->created_at?->toIso8601String(),
                'date' => $item->created_at?->format('d.m.Y'),
            ])->values()->all(),
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'total' => $paginator->total(),
            ],
        ]);
    }

    public function store(Request $request, int $rid): JsonResponse|RedirectResponse
    {
        $wantsJson = $request->expectsJson() || $request->ajax();

        try {
            $review = $this->reviews->submit($rid, $request->all(), (string) $request->ip());
            $message = $review->active
                ? __('jReviews::frontend.success_published')
                : __('jReviews::frontend.success_moderation');

            if ($wantsJson) {
                return response()->json([
                    'ok' => true,
                    'moderated' => !$review->active,
                    'message' => $message,
                    'summary' => $this->reviews->ratingFor($rid),
                    'next_token' => $this->reviews->issueToken($rid),
                ], 201);
            }

            return back()->with('jreviews_status', $message);
        } catch (ValidationException $e) {
            if ($wantsJson) {
                return response()->json([
                    'ok' => false,
                    'message' => $e->validator->errors()->first(),
                    'errors' => $e->errors(),
                ], 422);
            }

            return back()->withErrors($e->errors())->withInput();
        } catch (HttpException $e) {
            if ($wantsJson) {
                return response()->json([
                    'ok' => false,
                    'message' => $e->getMessage(),
                ], $e->getStatusCode());
            }

            return back()->with('jreviews_error', $e->getMessage())->withInput();
        }
    }
}
