<?php

namespace App\Services\School;

use App\Models\Todo;
use App\Repositories\TodoRepository;
use App\Support\SchoolContext;
use Illuminate\Support\Collection;

class TodoService
{
    public function __construct(protected TodoRepository $todos)
    {
    }

    public function indexData(int $schoolId, ?string $search = null): array
    {
        $items = $this->todos->listForSchool($schoolId, $search);

        return [
            'todos' => $this->formatList($items),
            'counts' => $this->todos->countsForSchool($schoolId),
        ];
    }

    public function store(int $schoolId, array $data): Todo
    {
        $admin = SchoolContext::admin();

        return $this->todos->create([
            'school_id' => $schoolId,
            'admin_id' => $admin?->id,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'status' => 'pending',
            'priority' => $data['priority'] ?? 'medium',
        ]);
    }

    public function updateStatus(Todo $todo, string $status): Todo
    {
        $this->todos->update($todo, ['status' => $status]);

        return $todo->fresh();
    }

    public function delete(Todo $todo): void
    {
        $this->todos->delete($todo);
    }

    protected function formatList(Collection $items): Collection
    {
        return $items->map(fn (Todo $todo) => [
            'id' => $todo->id,
            'content' => $todo->title,
            'created_at' => $todo->created_at?->format('d M Y') ?? '—',
            'status' => $todo->status === 'in_progress' ? 'pending' : $todo->status,
        ]);
    }
}
