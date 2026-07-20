<?php

namespace App\Http\Controllers\Admin;

class ChatController extends AdminController
{
    public function index()
    {
        $contacts = collect([
            ['id' => 1, 'name' => 'Shahid Butt', 'initial' => 'S', 'preview' => 'Certificate Ready', 'time' => '4 hours ago', 'phone' => '+933012345678', 'active' => true],
            ['id' => 2, 'name' => 'Adeel Abbasi', 'initial' => 'A', 'preview' => 'Fee Payment Received', 'time' => '1 day ago', 'phone' => '+933477338043', 'active' => false],
            ['id' => 3, 'name' => 'Sead Javed', 'initial' => 'S', 'preview' => 'Thank you', 'time' => '2 days ago', 'phone' => '+933154224612', 'active' => false],
        ]);

        return $this->adminView('chat.index', [
            'pageTitle' => __('admin.menu.chat'),
            'hidePageHead' => true,
            'breadcrumb' => [
                ['label' => __('admin.students.overview'), 'url' => route('admin.dashboard')],
                ['label' => __('admin.menu.chat')],
            ],
            'contacts' => $contacts,
            'activeContact' => $contacts->first(),
        ]);
    }
}
