<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\UpdateSitePageRequest;
use App\Models\SitePage;
use Illuminate\Http\RedirectResponse;

class SitePageController extends AdminController
{
    public function edit(string $slug)
    {
        abort_unless(in_array($slug, ['privacy-policy', 'terms-and-conditions'], true), 404);

        $page = SitePage::query()->firstOrCreate(
            ['slug' => $slug],
            [
                'title' => $slug === 'privacy-policy' ? 'Privacy Policy' : 'Terms and Conditions',
                'content' => '',
                'is_published' => true,
            ]
        );

        return $this->adminView('pages.edit', [
            'pageTitle' => $page->title,
            'breadcrumb' => [
                ['label' => __('admin.menu.dashboard'), 'url' => route('admin.dashboard')],
                ['label' => $page->title],
            ],
            'page' => $page,
        ]);
    }

    public function update(UpdateSitePageRequest $request, string $slug): RedirectResponse
    {
        abort_unless(in_array($slug, ['privacy-policy', 'terms-and-conditions'], true), 404);

        $page = SitePage::query()->firstOrCreate(['slug' => $slug], [
            'title' => $slug === 'privacy-policy' ? 'Privacy Policy' : 'Terms and Conditions',
        ]);

        $page->update($request->validated());

        return back()->with('success', __('admin.pages.updated'));
    }
}
