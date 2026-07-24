<?php

namespace App\Http\Controllers\Auth;

use App\Contracts\Services\PanelAuthServiceInterface;
use App\Contracts\Services\SchoolRegistrationServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterStepOneRequest;
use App\Http\Requests\RegisterStepTwoRequest;
use App\Models\Plan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function __construct(
        private readonly SchoolRegistrationServiceInterface $registration,
        private readonly PanelAuthServiceInterface $auth,
    ) {
    }

    public function stepOne(): View
    {
        return view('web.auth.register-step-one');
    }

    public function storeStepOne(RegisterStepOneRequest $request): RedirectResponse
    {
        session(['register' => array_merge(session('register', []), $request->validated())]);

        return redirect()->route('register.step-two');
    }

    public function stepTwo(): RedirectResponse|View
    {
        if (! session('register.name')) {
            return redirect()->route('register.step-one');
        }

        return view('web.auth.register-step-two');
    }

    public function storeStepTwo(RegisterStepTwoRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['currency'] = \App\Support\Currency::forCountry($data['country'] ?? 'AF', $data['currency'] ?? null);

        session(['register' => array_merge(session('register', []), $data)]);

        return redirect()->route('register.step-three');
    }

    public function stepThree(): RedirectResponse|View
    {
        if (! session('register.country') && ! session('payment_success')) {
            return redirect()->route('register.step-one');
        }

        $plans = Plan::query()->orderBy('price_afn')->get();
        $currency = \App\Support\Currency::resolve(
            session('register.currency'),
            session('register.country')
        );

        return view('web.auth.register-step-three', compact('plans', 'currency'));
    }

    public function complete(Request $request): RedirectResponse
    {
        $payload = session('register');

        if (! is_array($payload) || empty($payload['email']) || empty($payload['password'])) {
            return redirect()->route('register.step-one');
        }

        $plan = Plan::query()->where('is_recommended', true)->first()
            ?? Plan::query()->orderBy('price_afn')->first();

        $country = $payload['country'] ?? 'AF';
        $currency = \App\Support\Currency::forCountry($country, $payload['currency'] ?? null);

        $admin = $this->registration->register([
            'name' => $payload['name'],
            'email' => $payload['email'],
            'password' => $payload['password'],
            'country' => $country,
            'currency' => $currency,
            'plan_id' => $plan?->id,
        ]);

        session()->forget('register');

        Auth::guard('school')->login($admin);
        $this->auth->regenerateSession($request);

        return redirect()
            ->route($this->auth->dashboardRoute('school'))
            ->with('success', __('auth.register.payment_success_desc'));
    }
}
