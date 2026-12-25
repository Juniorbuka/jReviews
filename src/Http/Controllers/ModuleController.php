<?php

namespace Jevo\JReviews\Http\Controllers;

use EvolutionCMS\Models\SiteContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Jevo\JReviews\JReviewsService;
use Jevo\JReviews\Models\Review;
use Symfony\Component\HttpKernel\Exception\HttpException;

class ModuleController
{
    public function __construct(
        private readonly JReviewsService $reviews
    ) {
    }

    public function index(Request $request)
    {
        $this->ensureAuthorized();

        $filters = [
            'status' => (string) $request->query('status', 'all'),
            'rid' => $request->query('rid') !== null && $request->query('rid') !== '' ? (int) $request->query('rid') : null,
            'q' => trim((string) $request->query('q', '')),
        ];

        $query = Review::query()->with(['resource:id,pagetitle,alias']);

        if ($filters['status'] === 'pending') {
            $query->pending();
        } elseif ($filters['status'] === 'active') {
            $query->active();
        }

        if ($filters['rid'] !== null && $filters['rid'] > 0) {
            $query->forResource($filters['rid']);
        }

        if ($filters['q'] !== '') {
            $term = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $filters['q']);
            $like = '%' . $term . '%';
            $query->where(static function ($q) use ($like): void {
                $q->where('name', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('review', 'like', $like)
                    ->orWhereHas('resource', static function ($rq) use ($like): void {
                        $rq->where('pagetitle', 'like', $like);
                    });
            });
        }

        $perPage = max(5, (int) config('jevo.jreviews.manager_per_page', 25));
        $items = $query->orderByDesc('created_at')->orderByDesc('id')->paginate($perPage)->withQueryString();

        $counts = [
            'all' => Review::query()->count(),
            'pending' => Review::query()->pending()->count(),
            'active' => Review::query()->active()->count(),
        ];

        return $this->renderModuleView('index', compact('items', 'filters', 'counts'));
    }

    public function edit(int $review)
    {
        $this->ensureAuthorized();

        $item = Review::query()->with(['resource:id,pagetitle,alias'])->find($review);
        if (!$item) {
            throw new HttpException(404);
        }

        return $this->renderModuleView('edit', compact('item'));
    }

    public function update(Request $request, int $review): RedirectResponse
    {
        $this->ensureAuthorized();

        $item = Review::find($review);
        if (!$item) {
            throw new HttpException(404);
        }

        $minRate = max(1, (int) config('jevo.jreviews.min_rate', 1));
        $maxRate = max($minRate, (int) config('jevo.jreviews.max_rate', 5));

        $validator = Validator::make($request->all(), [
            'rid' => ['required', 'integer', 'min:1'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:160'],
            'review' => ['required', 'string', 'max:5000'],
            'reply' => ['nullable', 'string', 'max:5000'],
            'rate' => ['required', 'integer', 'min:' . $minRate, 'max:' . $maxRate],
            'active' => ['nullable', 'boolean'],
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $validated = $validator->validated();
        if (!SiteContent::query()->where('id', (int) $validated['rid'])->exists()) {
            return back()
                ->withErrors(['rid' => __('jReviews::module.error_resource_missing')])
                ->withInput();
        }

        $this->reviews->updateReview($item, [
            'rid' => (int) $validated['rid'],
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'review' => $validated['review'],
            'reply' => $validated['reply'] ?? null,
            'rate' => (int) $validated['rate'],
            'active' => $request->boolean('active'),
        ]);

        return redirect()
            ->route('jReviews.manager.index')
            ->with('status', __('jReviews::module.saved'));
    }

    public function toggle(int $review): RedirectResponse
    {
        $this->ensureAuthorized();

        $item = Review::find($review);
        if (!$item) {
            throw new HttpException(404);
        }

        $updated = $this->reviews->toggleActive($item);
        $message = $updated->active
            ? __('jReviews::module.published')
            : __('jReviews::module.unpublished');

        return back()->with('status', $message);
    }

    public function destroy(int $review): RedirectResponse
    {
        $this->ensureAuthorized();

        $item = Review::find($review);
        if (!$item) {
            throw new HttpException(404);
        }

        $this->reviews->deleteReview($item);

        return redirect()
            ->route('jReviews.manager.index')
            ->with('status', __('jReviews::module.deleted'));
    }

    public function bulk(Request $request): RedirectResponse
    {
        $this->ensureAuthorized();

        $action = (string) $request->input('action', '');
        $ids = array_values(array_unique(array_filter(array_map('intval', (array) $request->input('ids', [])))));

        if ($ids === [] || !in_array($action, ['publish', 'unpublish', 'delete'], true)) {
            return back();
        }

        $items = Review::query()->whereIn('id', $ids)->get();
        $touchedRids = [];

        foreach ($items as $item) {
            $touchedRids[$item->rid] = true;
            if ($action === 'delete') {
                $item->delete();
            } elseif ($action === 'publish') {
                $item->active = true;
                $item->save();
            } elseif ($action === 'unpublish') {
                $item->active = false;
                $item->save();
            }
        }

        foreach (array_keys($touchedRids) as $rid) {
            $this->reviews->recalculateRating((int) $rid);
        }

        $key = match ($action) {
            'publish' => 'jReviews::module.bulk_published',
            'unpublish' => 'jReviews::module.bulk_unpublished',
            default => 'jReviews::module.bulk_deleted',
        };

        return back()->with('status', __($key, ['count' => $items->count()]));
    }

    /**
     * Automatically render the native Evo UI view when `evolution-cms/evo-ui` is installed,
     * falling back to the standalone Evolution CMS manager view otherwise.
     *
     * @param array<string, mixed> $data
     */
    protected function renderModuleView(string $view, array $data)
    {
        $hasEvoUI = class_exists(\EvoUI\Support\ManagerContext::class);
        $surface = $hasEvoUI ? 'evo.' : '';

        if ($hasEvoUI) {
            $manager = app(\EvoUI\Support\ManagerContext::class);
            $theme = $manager->theme();
            $managerLanguage = strtolower((string) $manager->language());
            $data += [
                'theme' => $theme,
                'themeMode' => $manager->themeMode($theme),
                'themeClasses' => $manager->themeClasses($theme),
                'themeBackground' => $manager->themeBackground($theme),
                'uiLocale' => str_starts_with($managerLanguage, 'en') || str_contains($managerLanguage, 'english') ? 'en' : 'uk',
            ];
        }

        return view('jReviews::module.' . $surface . $view, $data);
    }

    protected function ensureAuthorized(): void
    {
        $evo = evo();
        $permission = (string) config('jevo.jreviews.manager_permission', 'edit_document');

        if (!$evo->isLoggedIn('mgr') || ($permission !== '' && !$evo->hasPermission($permission))) {
            throw new HttpException(403, __('jReviews::module.forbidden'));
        }
    }
}
