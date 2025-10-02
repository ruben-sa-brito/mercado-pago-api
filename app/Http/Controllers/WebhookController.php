<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Payment;

class WebhookController extends Controller
{
    public function handle(Request $request)
    {
        $secret = env('MERCADO_PAGO_WEBHOOK_SECRET');
        $signatureHeader = $request->header('x-signature'); 
        $xRequestId = $request->header('x-request-id');
        $parts = explode(',', $signatureHeader);             
        $hashPart = null;
        $ts = null;

        $body = $request->getContent();
        $data = json_decode($body, true);

        
        $dataID = $data['data']['id'] ?? null;

        if (!$dataID) {
            return response()->json(['error' => 'ID não informado'], 400);
        }

        foreach ($parts as $part) {
            if (str_starts_with($part, 'v1=')) {
                $hashPart = substr($part, 3);
            }
            if (str_starts_with($part, 'ts=')) { 
                $ts = substr($part, 3);
            }
        }

        if (!$hashPart || !$ts) {
            return response()->json(['error' => 'Assinatura inválida'], 401);
        }

        $manifest = "id:$dataID;request-id:$xRequestId;ts:$ts;";
        $sha = hash_hmac('sha256', $manifest, $secret);

        
        if (!hash_equals($sha, $hashPart)) {
            return response()->json(['error' => 'Assinatura inválida'], 401);
        }

        $paymentId = $data['data']['id'];

        
        $response = Http::withToken(env('MERCADO_PAGO_ACCESS_TOKEN'))
            ->get("https://api.mercadopago.com/v1/payments/{$paymentId}");
            
        if ($response->failed()) {
            return response()->json(['error' => 'Erro ao consultar Mercado Pago'], 500);
        }
            
            
        $paymentInfo = $response->json();
        
        
        $payment = Payment::where('external_id', $paymentInfo['external_reference'])->first();
        

        if ($payment) {
            $payment->status = strtoupper($paymentInfo['status']); 
            $payment->save();
            
        }

        return response()->json(['success' => true]);
    }
}
