<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(): View
    {
        $services = Service::with(['customer', 'vehicle', 'payments'])
            ->when(request('search'), function ($query) {
                $search = request('search');
                $query->where(function ($q) use ($search) {
                    $q->where('garage_entry_no', 'like', "%{$search}%")
                        ->orWhereHas('customer', fn($sq) => $sq->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('vehicle', fn($sq) => $sq->where('plate_number', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(15);

        return view('payments.index', compact('services'));
    }

    public function indexForService(Service $service): View
    {
        $payments = $service->payments()->with('receivedBy')->latest()->get();
        $totalPaid = $payments->sum('amount_paid');
        $balance = $service->total_cost - $totalPaid;
        return view('payments.service-index', compact('service', 'payments', 'totalPaid', 'balance'));
    }

    public function store(Request $request, Service $service): RedirectResponse
    {
        // For M-Pesa, the amount is the full outstanding balance and it's sent via STK push.
        // For Cash, it's manually entered.
        $isMpesa = $request->payment_method === 'M-Pesa';

        $data = $request->validate([
            'amount_paid' => $isMpesa ? 'nullable|numeric' : 'required|numeric|min:1',
            'payment_method' => 'required|in:Cash,M-Pesa',
            'mpesa_transaction_code' => 'nullable|string|max:20',
            'mpesa_phone' => 'required_if:payment_method,M-Pesa|nullable|string|max:20',
            'notes' => 'nullable|string|max:500',
        ]);

        $amount = $isMpesa ? $service->balance : $data['amount_paid'];

        if ($amount <= 0) {
            return back()->withErrors(['mpesa_phone' => 'Balance is already cleared or invalid.'])->withInput();
        }

        if ($isMpesa) {
            // Validate phone number format
            if (!preg_match('/^\+?\d{9,15}$/', $data['mpesa_phone'] ?? '')) {
                return back()->withErrors(['mpesa_phone' => 'Enter a valid phone number.'])->withInput();
            }

            try {
                // Initiate real STK push
                $response = \App\Services\MpesaService::stkPush(
                    $data['mpesa_phone'],
                    $amount,
                    $service->id
                );

                // Create a pending payment record with tracking IDs
                $service->payments()->create([
                    'amount_paid' => $amount,
                    'payment_method' => 'M-Pesa',
                    'mpesa_phone' => $data['mpesa_phone'],
                    'merchant_request_id' => $response['MerchantRequestID'] ?? null,
                    'checkout_request_id' => $response['CheckoutRequestID'] ?? null,
                    'payment_status' => 'Unpaid',  // Wait for callback for 'Paid'
                    'received_by' => auth()->id(),
                    'notes' => 'STK Push Initiated',
                ]);

                return redirect()->route('payments.indexForService', $service)
                    ->with('success', 'STK Push sent to ' . $data['mpesa_phone'] . '. Please complete payment on your phone.');
            } catch (\Exception $e) {
                return back()->withErrors(['mpesa_phone' => 'Failed to initiate STK push: ' . $e->getMessage()])->withInput();
            }
        }

        // Cash flow:
        $service->payments()->create(array_merge($data, [
            'payment_status' => 'Unpaid',  // updated automatically in Payment::booted()
            'received_by' => auth()->id(),
        ]));

        return redirect()->route('payments.indexForService', $service)
            ->with('success', 'Payment recorded successfully.');
    }

    public function destroy(Service $service, Payment $payment): RedirectResponse
    {
        $payment->delete();
        return redirect()->route('payments.indexForService', $service)
            ->with('success', 'Payment record removed.');
    }
}
