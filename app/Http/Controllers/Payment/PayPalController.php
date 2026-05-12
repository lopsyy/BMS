<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\DocumentRequest;
use Illuminate\Support\Facades\Auth;

class PayPalController extends Controller
{
// app/Http/Controllers/Payment/PayPalController.php

public function createPayment(Request $request)
    {
        $request->validate(['document_type' => 'required']);

       
        $document = DocumentRequest::create([
            'user_id' => Auth::id(),
            'document_type' => $request->document_type,
            'paypal_order_id' => 'TEMP_' . uniqid(), 
            'status' => 'Awaiting Payment',
        ]);

        $clientId = config('services.paypal.client_id');
        $secret = config('services.paypal.secret');

        $response = Http::withBasicAuth($clientId, $secret)
            ->post('https://api-m.sandbox.paypal.com/v2/checkout/orders', [
                'intent' => 'CAPTURE',
                'purchase_units' => [[
                    'reference_id' => (string) $document->id, // Now this works!
                    'amount' => [
                        'currency_code' => 'USD',
                        'value' => '1.00'
                    ]
                ]]
            ]);

        if ($response->successful()) {
            
            $paypalOrderId = $response->json('id');
            
            $document->update([
                'paypal_order_id' => $paypalOrderId
            ]);

            foreach ($response->json('links') as $link) {
                if ($link['rel'] === 'approve') {
                    return redirect()->away($link['href']);
                }
            }
        }

        $document->delete();
        return back()->with('error', 'Something went wrong connecting to PayPal. Please try again.');
    }
}