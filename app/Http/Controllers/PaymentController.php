<?php

namespace App\Http\Controllers;

use App\Support\MediGuideCatalog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(MediGuideCatalog $catalog): View
    {
        return view('payment.index', $catalog->paymentPage());
    }

    public function show(string $slug, MediGuideCatalog $catalog): View|RedirectResponse
    {
        $packages = collect(config('mediguide.service_packages', []));
        $package  = $packages->firstWhere('slug', $slug);

        if (! $package) {
            return redirect()->route('payment.index');
        }

        $paymentMethods = collect($package['payment_methods'])
            ->mapWithKeys(fn ($key) => [$key => config("mediguide.payment_info.{$key}", [])])
            ->all();

        return view('payment.checkout', array_merge($catalog->basePageData(), [
            'package'        => $package,
            'paymentMethods' => $paymentMethods,
        ]));
    }

    public function confirm(string $slug, Request $request, MediGuideCatalog $catalog): View|RedirectResponse
    {
        $packages = collect(config('mediguide.service_packages', []));
        $package  = $packages->firstWhere('slug', $slug);

        if (! $package) {
            return redirect()->route('payment.index');
        }

        $validated = $request->validate([
            'payment_method' => ['required', 'string'],
            'payer_name'     => ['required', 'string', 'max:120'],
            'payer_email'    => ['required', 'email', 'max:180'],
            'payer_phone'    => ['required', 'string', 'max:30'],
            'reference'      => ['required', 'string', 'max:120'],
        ]);

        return view('payment.confirmed', array_merge($catalog->basePageData(), [
            'package' => $package,
            'payer'   => $validated,
            'contact' => config('mediguide.contact', []),
        ]));
    }
}
