<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::query();

        if ($request->has('cpf')) {
            $query->where('cpf', $request->cpf);
        }

        if ($request->has('paymentMethod')) {
            $query->where('paymentMethod', $request->paymentMethod);
        }

        return response()->json($query->get());
    }

    
    public function store(Request $request)
    {
        $data = $request->validate([
            'cpf' => 'required|string|max:14',
            'description' => 'required|string',
            'amount' => 'required|numeric',
            'paymentMethod' => 'required|in:PIX,CREDIT_CARD',
            'status' => 'required|in:APPROVED,PENDING,REJECTED'
        ]);

        $payment = Payment::create($data);

        
        $response = Http::withToken(env('MERCADO_PAGO_ACCESS_TOKEN'))
            ->post('https://api.mercadopago.com/checkout/preferences', [
                "items" => [
                    [
                        "title" => $data['description'],
                        "quantity" => 1,
                        "unit_price" => (float) $data['amount']
                    ]
                ],
                "external_reference" => (string) $payment->id
            ]);

        $mpData = $response->json();

        $payment->update([
            'external_id' => $mpData['external_reference'] ?? null,
        ]);

        
        return response()->json([
            'payment' => $payment,
            'init_point' => $mpData['init_point'] ?? null 
        ], 201);
    }

    
    public function show($id)
    {
        $payment = Payment::findOrFail($id);
        return response()->json($payment);
    }

    
    public function update(Request $request, $id)
    {
        $payment = Payment::findOrFail($id);

        $data = $request->validate([
            'cpf' => 'string|max:14',
            'description' => 'string',
            'amount' => 'numeric',
            'paymentMethod' => 'in:PIX,CREDIT_CARD',
            'status' => 'required|in:APPROVED,PENDING,REJECTED'
        ]);

        $payment->update($data);

        return response()->json($payment);
    }
}
