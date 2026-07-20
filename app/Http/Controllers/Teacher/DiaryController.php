<?php

namespace App\Http\Controllers\Teacher;

class DiaryController extends TeacherBaseController
{
    public function index()
    {
        return $this->teacherView('diary.index', [
            'pageTitle' => __('teacher.diary.title'),
            'breadcrumb' => $this->teacherBreadcrumb([['label' => __('teacher.diary.title')]]),
            'entries' => [
                ['class' => 'Class One', 'section' => 'A', 'date' => '11/20/2025', 'edited_by' => 'Hammad Habib', 'id' => 1],
                ['class' => 'Class Two', 'section' => 'B', 'date' => '11/18/2025', 'edited_by' => 'Muhammad Habib', 'id' => 2],
            ],
        ]);
    }

    public function show($diary)
    {
        return $this->teacherView('diary.show', [
            'pageTitle' => __('teacher.diary.detail_title'),
            'breadcrumb' => $this->teacherBreadcrumb([
                ['label' => __('teacher.diary.title'), 'url' => route('teacher.diary.index')],
                ['label' => __('teacher.diary.detail_title')],
            ]),
            'diary' => [
                'class' => 'Class One',
                'section' => 'A',
                'date' => '2025-11-29',
                'content' => 'This is for class one today you have no diary',
                'sent_by' => 'You',
                'total_students' => 1,
            ],
            'students' => [
                ['name' => 'Usman Arshad', 'family' => 'Arshad Ali', 'status' => 'unread'],
            ],
        ]);
    }
}
