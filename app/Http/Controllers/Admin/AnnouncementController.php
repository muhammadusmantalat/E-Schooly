<?php

namespace App\Http\Controllers\Admin;

class AnnouncementController extends AdminController
{
    public function index()
    {
        return $this->adminView('announcements.index', [
            'pageTitle' => __('admin.menu.announcements'),
            'breadcrumb' => [
                ['label' => __('admin.students.overview'), 'url' => route('admin.dashboard')],
                ['label' => __('admin.menu.announcements')],
            ],
            'stats' => [
                'recipients' => 2,
                'recipients_pct' => 100,
                'emails' => 0,
                'emails_pct' => 0,
                'whatsapp' => 0,
                'whatsapp_pct' => 0,
            ],
            'announcements' => collect([
                ['title' => 'Certificate Ready', 'type' => 'Student Certificate', 'app_status' => '1/1', 'whatsapp_status' => '0/0', 'description' => 'The certificate for Appreciation for your student is ready.', 'date' => '04 Mar 2026'],
                ['title' => 'Fee Payment Received', 'type' => 'Fee Submission', 'app_status' => '0/0', 'whatsapp_status' => '0/0', 'description' => 'Fee payment of 4,000 AFN has been received successfully.', 'date' => '03 Mar 2026'],
                ['title' => 'New Exam Scheduled', 'type' => 'Exam Schedule', 'app_status' => '1/1', 'whatsapp_status' => '0/0', 'description' => 'Mid-term exam has been scheduled for Class 10.', 'date' => '02 Mar 2026'],
            ]),
        ]);
    }
}
