@extends('web.layouts.admin')

@section('content')
    <div class="students-page school-module-page">
        <div class="students-page__top school-reveal">
            <div class="students-page__top-actions">
                @include('web.components.button', [
                    'href' => route('admin.reviews.create'),
                    'text' => __('admin.reviews.create'),
                    'icon' => 'fa-plus',
                    'variant' => 'navy',
                ])
            </div>
        </div>

        <div class="students-panel card card--flat school-reveal" data-delay="80">
            <div class="students-panel__head">
                <h3 class="students-panel__title">{{ __('admin.reviews.title') }}</h3>
            </div>
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover students-table mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('admin.reviews.author') }}</th>
                                <th>{{ __('admin.reviews.school_name') }}</th>
                                <th>{{ __('admin.reviews.rating') }}</th>
                                <th>{{ __('admin.reviews.status') }}</th>
                                <th class="text-end">{{ __('admin.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($reviews as $review)
                                <tr>
                                    <td>
                                        <strong>{{ $review->author_name }}</strong>
                                        <div class="small text-muted">{{ Str::limit($review->quote, 60) }}</div>
                                    </td>
                                    <td>{{ $review->school_name ?? $review->school?->name ?? '—' }}</td>
                                    <td>{{ $review->rating }}/5</td>
                                    <td>
                                        @if ($review->is_published)
                                            <span class="badge bg-success">{{ __('admin.reviews.published_label') }}</span>
                                        @else
                                            <span class="badge bg-secondary">{{ __('admin.reviews.draft_label') }}</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.reviews.edit', $review) }}" class="students-table__action"><i class="fa-solid fa-pen"></i></a>
                                        <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" class="d-inline" onsubmit="return confirm(@json(__('admin.reviews.confirm_delete')))">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="students-table__action students-table__action--danger"><i class="fa-solid fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">{{ __('admin.reviews.no_results') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($reviews->hasPages())
                <div class="p-3">{{ $reviews->links() }}</div>
            @endif
        </div>
    </div>
@endsection
