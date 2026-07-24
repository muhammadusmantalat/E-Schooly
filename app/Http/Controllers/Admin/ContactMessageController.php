<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\UpdateContactMessageRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;

class ContactMessageController extends AdminController
{
    public function index()
    {
        return $this->adminView('contacts.index', [
            'pageTitle' => __('admin.contacts.title'),
            'breadcrumb' => [
                ['label' => __('admin.menu.dashboard'), 'url' => route('admin.dashboard')],
                ['label' => __('admin.menu.contacts')],
            ],
            'messages' => ContactMessage::query()->latest()->paginate(20),
        ]);
    }

    public function show(ContactMessage $contact)
    {
        $contact->markRead();

        return $this->adminView('contacts.show', [
            'pageTitle' => __('admin.contacts.show'),
            'breadcrumb' => [
                ['label' => __('admin.menu.dashboard'), 'url' => route('admin.dashboard')],
                ['label' => __('admin.menu.contacts'), 'url' => route('admin.contacts.index')],
                ['label' => __('admin.contacts.show')],
            ],
            'message' => $contact->fresh(),
        ]);
    }

    public function update(UpdateContactMessageRequest $request, ContactMessage $contact): RedirectResponse
    {
        $contact->update($request->validated());

        return back()->with('success', __('admin.contacts.updated'));
    }

    public function destroy(ContactMessage $contact): RedirectResponse
    {
        $contact->delete();

        return redirect()
            ->route('admin.contacts.index')
            ->with('success', __('admin.contacts.deleted'));
    }
}
