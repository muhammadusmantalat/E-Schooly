<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Plan;

class PricingController extends Controller
{
    public function index()
    {
        $plans = Plan::orderBy('price_afn')->get();

        return view('web.public.pricing', compact('plans'));
    }
}
