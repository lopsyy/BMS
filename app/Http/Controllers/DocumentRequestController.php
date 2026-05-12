<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DocumentRequest;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Payment\PayPalController;

class DocumentRequestController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'document_type' => 'required|string',
            'payment_method' => 'required|in:paypal,cash',
        ]);

        if ($request->payment_method === 'paypal') {
            return app(PayPalController::class)->createPayment($request);
        }

        DocumentRequest::create([
            'user_id' => Auth::id(),
            'document_type' => $request->document_type,
            'status' => 'Pending (Cash on Pickup)',
            'paypal_order_id' => 'CASH-' . strtoupper(uniqid()), 
        ]);

        return redirect()->route('dashboard')->with('success', 'Request submitted successfully!');
    }
}