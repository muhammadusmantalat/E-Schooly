<?php

namespace App\Http\Controllers\School;

use App\Services\School\SchoolChatService;
use App\Support\SchoolContext;
use Illuminate\Http\Request;

class ChatController extends SchoolController
{
    public function __construct(protected SchoolChatService $chatService)
    {
    }

    public function index(Request $request)
    {
        $data = $this->chatService->index(
            SchoolContext::requireSchoolId(),
            $request->query('q')
        );

        return $this->schoolView('chat.index', array_merge([
            'pageTitle' => __('school.menu.chat'),
            'hidePageHead' => true,
            'breadcrumb' => [
                ['label' => __('school.students.overview'), 'url' => route('school.dashboard')],
                ['label' => __('school.menu.chat')],
            ],
        ], $data));
    }
}
