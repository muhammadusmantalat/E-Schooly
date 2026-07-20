<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterStepOneRequest;
use App\Http\Requests\RegisterStepTwoRequest;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    public function stepOne()
    {
        return view('web.auth.register-step-one');
    }

    public function storeStepOne(RegisterStepOneRequest $request)
    {
        session(['register' => array_merge(session('register', []), $request->validated())]);

        return redirect()->route('register.step-two');
    }

    public function stepTwo()
    {
        if (! session('register.name')) {
            return redirect()->route('register.step-one');
        }

        return view('web.auth.register-step-two');
    }

    public function storeStepTwo(RegisterStepTwoRequest $request)
    {
        session(['register' => array_merge(session('register', []), $request->validated())]);

        return redirect()->route('register.step-three');
    }

    public function stepThree()
    {
        if (! session('register.country') && ! session('payment_success')) {
            return redirect()->route('register.step-one');
        }

        $plans = \App\Models\Plan::orderBy('price_afn')->get();
        $currency = session('register.currency', 'AFN');

        return view('web.auth.register-step-three', compact('plans', 'currency'));
    }

    public function complete(Request $request)
    {
        session()->forget('register');

        return redirect()
            ->route('register.step-three')
            ->with('payment_success', true);
    }
}
