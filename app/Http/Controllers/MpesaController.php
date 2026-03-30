<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Payment;
use App\Models\Service;

class MpesaController extends Controller
{
    /**
     * Handle STK Push Callback from Safaricom.
     */
    public function callback(Request $request)
    {
        $payload = $request->getContent();
        Log::info('M-Pesa Callback Payload: ' . $payload);

        $data = json_decode($payload, true);
        if (!$data || !isset($data['Body']['stkCallback'])) {
            return response()->json(['message' => 'Invalid payload'], 400);
        }

        $callback = $data['Body']['stkCallback'];
        $resultCode = $callback['ResultCode'];
        $checkoutID = $callback['CheckoutRequestID'];

        $payment = Payment::where('checkout_request_id', $checkoutID)->first();

        if ($resultCode == 0 && $payment) {
            $meta = $callback['CallbackMetadata']['Item'] ?? [];
            $transCode = null;

            foreach ($meta as $item) {
                if ($item['Name'] === 'MpesaReceiptNumber') {
                    $transCode = $item['Value'];
                    break;
                }
            }

            $payment->update([
                'mpesa_transaction_code' => $transCode,
                'payment_status' => 'Paid',
                'paid_at' => now(),
            ]);

            Log::info("Payment Successful: CheckoutID $checkoutID, TransCode $transCode");
        } else {
            Log::warning("Payment Failed or Not Found ($resultCode): CheckoutID $checkoutID");
        }

        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Success']);
    }
}
