<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactRequest;
use App\Models\ContactMessage;
use App\Models\Plan;
use App\Models\Review;
use App\Models\SitePage;
use Illuminate\Http\RedirectResponse;

class HomeController extends Controller
{
    public function index()
    {
        $plans = Plan::orderBy('price_afn')->get();
        $reviews = Review::published()->limit(6)->get();

        return view('web.public.home', compact('plans', 'reviews'));
    }

    public function features()
    {
        return view('web.public.features');
    }

    public function privacy()
    {
        $page = SitePage::findBySlug('privacy-policy');

        return view('web.public.page', [
            'page' => $page,
            'fallbackTitle' => __('public.pages.privacy_title'),
        ]);
    }

    public function terms()
    {
        $page = SitePage::findBySlug('terms-and-conditions');

        return view('web.public.page', [
            'page' => $page,
            'fallbackTitle' => __('public.pages.terms_title'),
        ]);
    }

    public function contact()
    {
        return view('web.public.contact');
    }

    public function storeContact(StoreContactRequest $request): RedirectResponse
    {
        ContactMessage::query()->create($request->validated());

        return back()->with('success', __('public.contact.success'));
    }
}
