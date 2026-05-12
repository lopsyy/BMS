<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DocumentRequest;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
   
    public function handlePayPalWebhook(Request $request)
    {
        
        
        $payload = $request->all();
        
        if ($payload['event_type'] === 'PAYMENT.CAPTURE.COMPLETED') {
            
            $orderId = $payload['resource']['custom_id']; 
            
            $document = DocumentRequest::find($orderId);
            
            if ($document && $document->status === 'pending') {
                $document->status = 'paid';
                $document->save();
              
                
                Log::info("Payment successfully recorded for Document ID: " . $orderId);
                return response()->json(['status' => 'success'], 200);
            }
        }

        return response()->json(['status' => 'acknowledged'], 200);
    }
}