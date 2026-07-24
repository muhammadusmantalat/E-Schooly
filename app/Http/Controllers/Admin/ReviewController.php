<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\StoreReviewRequest;
use App\Http\Requests\Admin\UpdateReviewRequest;
use App\Models\Review;
use App\Models\School;
use Illuminate\Http\RedirectResponse;

class ReviewController extends AdminController
{
    public function index()
    {
        return $this->adminView('reviews.index', [
            'pageTitle' => __('admin.reviews.title'),
            'breadcrumb' => [
                ['label' => __('admin.menu.dashboard'), 'url' => route('admin.dashboard')],
                ['label' => __('admin.menu.reviews')],
            ],
            'reviews' => Review::query()->with('school')->orderBy('sort_order')->latest()->paginate(20),
        ]);
    }

    public function create()
    {
        return $this->adminView('reviews.create', [
            'pageTitle' => __('admin.reviews.create'),
            'breadcrumb' => [
                ['label' => __('admin.menu.dashboard'), 'url' => route('admin.dashboard')],
                ['label' => __('admin.menu.reviews'), 'url' => route('admin.reviews.index')],
                ['label' => __('admin.reviews.create')],
            ],
            'schools' => School::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(StoreReviewRequest $request): RedirectResponse
    {
        Review::query()->create($request->validated());

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', __('admin.reviews.created'));
    }

    public function edit(Review $review)
    {
        return $this->adminView('reviews.edit', [
            'pageTitle' => __('admin.reviews.edit'),
            'breadcrumb' => [
                ['label' => __('admin.menu.dashboard'), 'url' => route('admin.dashboard')],
                ['label' => __('admin.menu.reviews'), 'url' => route('admin.reviews.index')],
                ['label' => __('admin.reviews.edit')],
            ],
            'review' => $review,
            'schools' => School::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(UpdateReviewRequest $request, Review $review): RedirectResponse
    {
        $review->update($request->validated());

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', __('admin.reviews.updated'));
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', __('admin.reviews.deleted'));
    }
}
