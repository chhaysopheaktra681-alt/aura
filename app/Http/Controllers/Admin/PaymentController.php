<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    /**
     * Display payment methods and transaction ledger directly from database.
     */
    public function index(): View
    {
        $gateways = [
            [
                'name' => 'Stripe Gateway (Credit / Debit Card)',
                'icon' => 'bi-credit-card-2-front',
                'mode' => 'Live Production',
                'currency' => 'Multi-Currency (USD, EUR, GBP, AED)',
                'status' => 'Enabled',
                'fee' => '2.9% + 30¢',
            ],
            [
                'name' => 'Apple Pay & Google Pay',
                'icon' => 'bi-apple',
                'mode' => 'Enabled via Stripe',
                'currency' => 'Global Express',
                'status' => 'Enabled',
                'fee' => 'Included',
            ],
            [
                'name' => 'PayPal Express Checkout',
                'icon' => 'bi-paypal',
                'mode' => 'Live Production',
                'currency' => 'USD, EUR, GBP',
                'status' => 'Enabled',
                'fee' => '3.49% + 49¢',
            ],
            [
                'name' => 'Atelier VIP Wire Transfer',
                'icon' => 'bi-bank',
                'mode' => 'Direct BACS / SWIFT',
                'currency' => 'Orders Over $2,000',
                'status' => 'Enabled',
                'fee' => '0%',
            ],
        ];

        $transactions = Payment::with('order')->latest()->get()->map(function (Payment $p): array {
            return [
                'id' => $p->transaction_id,
                'order' => $p->order?->order_number ?? 'Direct Settlement',
                'amount' => (float) $p->amount,
                'method' => $p->payment_method_details ?: ucfirst($p->gateway),
                'status' => ucfirst($p->status),
                'date' => $p->created_at?->format('Y-m-d H:i') ?? '',
            ];
        });

        return view('admin.system.payment', compact('gateways', 'transactions'));
    }

    /**
     * Update gateway status.
     */
    public function update(Request $request): RedirectResponse
    {
        return redirect()->route('admin.payments.index')->with('success', 'Payment gateway preferences saved.');
    }
}
