<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function switch(Request $request, string $locale)
    {
        if (! in_array($locale, ['en', 'ur', 'fa'], true)) {
            abort(404);
        }

        $request->session()->put('locale', $locale);

        $redirect = $request->query('redirect');
        if (is_string($redirect) && str_starts_with($redirect, '/')) {
            return redirect($redirect);
        }

        return redirect()->back();
    }
}
