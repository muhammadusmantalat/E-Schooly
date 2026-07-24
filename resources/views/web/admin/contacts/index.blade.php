@extends('web.layouts.admin')

@section('content')
    <div class="students-page school-module-page">
        <div class="students-panel card card--flat school-reveal">
            <div class="students-panel__head">
                <h3 class="students-panel__title">{{ __('admin.contacts.title') }}</h3>
            </div>
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover students-table mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('admin.contacts.from') }}</th>
                                <th>{{ __('admin.contacts.subject') }}</th>
                                <th>{{ __('admin.contacts.status') }}</th>
                                <th>{{ __('admin.contacts.received') }}</th>
                                <th class="text-end">{{ __('admin.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($messages as $message)
                                <tr class="{{ $message->status === 'new' ? 'table-warning' : '' }}">
                                    <td>
                                        <strong>{{ $message->name }}</strong>
                                        <div class="small text-muted">{{ $message->email }}</div>
                                    </td>
                                    <td>{{ $message->subject ?? '—' }}</td>
                                    <td><span class="badge bg-secondary">{{ $message->status }}</span></td>
                                    <td>{{ $message->created_at?->format('d M Y H:i') }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.contacts.show', $message) }}" class="students-table__action"><i class="fa-solid fa-eye"></i></a>
                                        <form action="{{ route('admin.contacts.destroy', $message) }}" method="POST" class="d-inline" onsubmit="return confirm(@json(__('admin.contacts.confirm_delete')))">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="students-table__action students-table__action--danger"><i class="fa-solid fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">{{ __('admin.contacts.no_results') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($messages->hasPages())
                <div class="p-3">{{ $messages->links() }}</div>
            @endif
        </div>
    </div>
@endsection
