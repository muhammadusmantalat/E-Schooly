<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Plan;

class HomeController extends Controller
{
    public function index()
    {
        $plans = Plan::orderBy('price_afn')->get();

        return view('web.public.home', compact('plans'));
    }

    public function features()
    {
        return view('web.public.features');
    }
}
