<?php

namespace App\Http\Controllers\Admin;

class DigitalLibraryController extends AdminController
{
    public function index()
    {
        return $this->adminView('digital-library.index', [
            'pageTitle' => __('admin.digital_library.page_title'),
            'breadcrumb' => [
                ['label' => __('admin.students.overview'), 'url' => route('admin.dashboard')],
                ['label' => __('admin.digital_library.page_title')],
            ],
            'stats' => [
                'resources' => 346,
                'categories' => 8,
                'downloads' => 2840,
                'pending' => 5,
            ],
            'categories' => [
                ['name' => 'Textbooks', 'count' => 82],
                ['name' => 'Notes', 'count' => 73],
                ['name' => 'Assignments', 'count' => 61],
                ['name' => 'eBooks', 'count' => 37],
                ['name' => 'Past Papers', 'count' => 23],
            ],
            'resources' => collect([
                ['title' => 'Mathematics Textbook G10', 'file' => 'PDF · 12.4 MB', 'category' => 'Textbooks', 'category_tone' => 'blue', 'class' => '10', 'subject' => 'Math', 'views' => 124, 'downloads' => 89, 'status' => 'published'],
                ['title' => 'Science Notes Ch.3', 'file' => 'PDF · 2.1 MB', 'category' => 'Notes', 'category_tone' => 'green', 'class' => '8', 'subject' => 'Science', 'views' => 87, 'downloads' => 45, 'status' => 'published'],
                ['title' => 'English Assignment Unit 2', 'file' => 'DOC · 0.8 MB', 'category' => 'Assignments', 'category_tone' => 'orange', 'class' => '9', 'subject' => 'English', 'views' => 56, 'downloads' => 22, 'status' => 'published'],
            ]),
        ]);
    }
}
