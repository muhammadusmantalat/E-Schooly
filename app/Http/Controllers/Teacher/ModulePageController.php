<?php

namespace App\Http\Controllers\Teacher;

class ModulePageController extends TeacherBaseController
{
    public function onlineClasses()
    {
        return $this->teacherView('online-classes.index', [
            'pageTitle' => __('teacher.online_classes.title'),
            'breadcrumb' => $this->teacherBreadcrumb([['label' => __('teacher.online_classes.title')]]),
            'sessions' => [
                ['title' => 'Algebra — Linear Equations', 'class' => 'Class 10A - Math', 'joined' => '28/32', 'started' => '12 min ago', 'status' => 'live', 'accent' => 'red'],
                ['title' => 'Geometry — Triangles', 'class' => 'Class 10A - Math', 'time' => '10:30 AM', 'duration' => '45 min', 'zoom' => 'zoom.us/j/8473921045', 'status' => 'tomorrow', 'date' => 'AUG 15', 'accent' => 'blue'],
                ['title' => "Physics — Newton's Laws", 'class' => 'Class 10A - Physics', 'time' => '11:30 AM', 'duration' => '60 min', 'zoom' => 'zoom.us/j/9283746510', 'status' => 'scheduled', 'date' => 'AUG 16', 'accent' => 'orange'],
                ['title' => 'Quadratic Equations', 'class' => 'Class 10A - Math', 'attended' => '32/32', 'duration' => '42 min', 'status' => 'ended', 'date' => 'AUG 12', 'accent' => 'gray'],
            ],
            'liveStudents' => [
                ['name' => 'Zara Ahmed', 'initial' => 'ZA', 'present' => true],
                ['name' => 'Ahmed Raza', 'initial' => 'AR', 'present' => true],
                ['name' => 'Fatima Malik', 'initial' => 'FM', 'present' => false],
            ],
        ]);
    }

    public function createOnlineClass()
    {
        return $this->teacherView('online-classes.create', [
            'pageTitle' => __('teacher.online_classes.create_title'),
            'breadcrumb' => $this->teacherBreadcrumb([
                ['label' => __('teacher.online_classes.title'), 'url' => route('teacher.online-classes.index')],
                ['label' => __('teacher.online_classes.create_title')],
            ]),
            'templates' => [
                ['name' => 'Math - 45 min', 'desc' => 'Class 10A · Weekly'],
                ['name' => 'Science Lab - 60 min', 'desc' => 'Class 9B · Bi-weekly'],
                ['name' => 'English - 40 min', 'desc' => 'Class 8C · Daily'],
            ],
            'liveStudents' => [
                ['name' => 'Zara Ahmed', 'initial' => 'ZA'],
                ['name' => 'Ahmed Raza', 'initial' => 'AR'],
                ['name' => 'Sara Khan', 'initial' => 'SK'],
            ],
        ]);
    }

    public function timetable()
    {
        return $this->teacherView('timetable.index', [
            'pageTitle' => __('teacher.timetable.title'),
            'breadcrumb' => $this->teacherBreadcrumb([['label' => __('teacher.timetable.title')]]),
            'stats' => ['classes' => 6, 'students' => 148, 'tasks' => 4],
            'schedule' => [
                ['time' => '09:00 AM', 'label' => 'Class 10A — Mathematics', 'room' => 'Room 204', 'tone' => 'blue'],
                ['time' => '10:30 AM', 'label' => 'Class 9B — Algebra', 'room' => 'Room 112', 'tone' => 'green'],
                ['time' => '12:00 PM', 'label' => 'Class 8C — Geometry', 'room' => 'Room 305', 'tone' => 'amber'],
                ['time' => '02:00 PM', 'label' => 'Class 11A — Physics', 'room' => 'Lab 1', 'tone' => 'navy'],
                ['time' => '03:30 PM', 'label' => 'Class 7B — English', 'room' => 'Room 108', 'tone' => 'red'],
            ],
            'tasks' => [
                ['text' => 'Grade Class 9B Exam Papers', 'due' => 'Due Today', 'tone' => 'red'],
                ['text' => 'Prepare Lesson Plan — Class 10A', 'due' => 'Tomorrow', 'tone' => 'amber'],
                ['text' => 'Submit Attendance Report', 'due' => 'Oct 18', 'tone' => 'blue'],
                ['text' => 'Upload Class 8C Notes', 'due' => 'Oct 20', 'tone' => 'blue'],
            ],
        ]);
    }

    public function chat()
    {
        return $this->teacherView('chat.index', [
            'pageTitle' => __('teacher.chat.title'),
            'breadcrumb' => $this->teacherBreadcrumb([['label' => __('teacher.chat.title')]]),
            'hidePageHead' => true,
            'contacts' => [
                ['id' => 1, 'name' => 'Shahid Butt', 'initial' => 'SB', 'phone' => '+923332752258', 'preview' => __('teacher.chat.preview_certificate'), 'time' => __('teacher.chat.time_hours_ago', ['count' => 4]), 'active' => true],
                ['id' => 2, 'name' => 'Ali Butt', 'initial' => 'AB', 'phone' => '+923001112233', 'preview' => __('teacher.chat.preview_thanks'), 'time' => __('teacher.chat.time_day_ago'), 'active' => false],
            ],
            'activeContact' => ['name' => 'Shahid Butt', 'phone' => '+923332752258'],
        ]);
    }

    public function aiChat()
    {
        return $this->teacherView('chat.ai', [
            'pageTitle' => __('teacher.chat.ai_title'),
            'breadcrumb' => $this->teacherBreadcrumb([
                ['label' => __('teacher.chat.title'), 'url' => route('teacher.chat.index')],
                ['label' => __('teacher.chat.ai_title')],
            ]),
            'hidePageHead' => true,
            'threads' => [
                ['id' => 1, 'title' => __('teacher.chat.new_chat'), 'active' => true],
            ],
        ]);
    }

    public function digitalLibrary()
    {
        return $this->teacherView('digital-library.index', [
            'pageTitle' => __('teacher.digital_library.title'),
            'breadcrumb' => $this->teacherBreadcrumb([['label' => __('teacher.digital_library.title')]]),
            'stats' => ['uploads' => 48, 'shared' => 41, 'downloads' => 1204, 'pending' => 3],
            'recent' => [
                ['title' => 'Quadratic Equations Notes', 'meta' => 'Class 10A · Mathematics', 'time' => '2 hrs ago', 'icon' => 'fa-file-pdf', 'tone' => 'blue'],
                ['title' => 'Physics Lab Manual', 'meta' => 'Class 9B · Physics', 'time' => 'Yesterday', 'icon' => 'fa-file-lines', 'tone' => 'purple'],
                ['title' => 'Assignment Week 3', 'meta' => 'Class 10A · Mathematics', 'time' => '2 days ago', 'icon' => 'fa-file-word', 'tone' => 'green'],
            ],
            'searchTags' => ['All', 'Math', 'English', 'Science', 'Physics'],
            'searchResults' => [
                ['title' => 'Real Numbers Textbook', 'type' => 'Textbook', 'class' => 'Class 10', 'tag' => 'math', 'icon' => 'fa-book', 'tone' => 'blue'],
                ['title' => 'Polynomials Notes', 'type' => 'Notes', 'class' => 'Class 10', 'tag' => 'math', 'icon' => 'fa-file-lines', 'tone' => 'green'],
                ['title' => 'English Grammar Guide', 'type' => 'Reference', 'class' => 'Class 9', 'tag' => 'english', 'icon' => 'fa-book-open', 'tone' => 'purple'],
                ['title' => 'Chemical Reactions Lab', 'type' => 'Notes', 'class' => 'Class 10', 'tag' => 'science', 'icon' => 'fa-flask', 'tone' => 'orange'],
                ['title' => 'Newton Laws Reference', 'type' => 'Reference', 'class' => 'Class 11', 'tag' => 'physics', 'icon' => 'fa-atom', 'tone' => 'blue'],
            ],
            'materials' => [
                ['title' => 'Quadratic Equations Notes', 'type' => 'PDF', 'class' => 'Class 10A', 'subject' => 'Mathematics', 'downloads' => 34, 'status' => 'shared'],
                ['title' => 'Assignment Week 3', 'type' => 'DOC', 'class' => 'Class 9B', 'subject' => 'Physics', 'downloads' => 18, 'status' => 'pending'],
            ],
            'students' => [
                ['name' => 'Ahmed Hassan', 'initial' => 'AH', 'shared' => true],
                ['name' => 'Fatima Malik', 'initial' => 'FM', 'shared' => false],
                ['name' => 'Zara Ahmed', 'initial' => 'ZA', 'shared' => true],
                ['name' => 'Hassan Ali', 'initial' => 'HA', 'shared' => true],
            ],
        ]);
    }

    protected function stub(string $view, string $title)
    {
        return $this->teacherView($view, [
            'pageTitle' => $title,
            'breadcrumb' => $this->teacherBreadcrumb([['label' => $title]]),
        ]);
    }
}
