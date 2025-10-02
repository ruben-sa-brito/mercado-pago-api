<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\WebhookController;

Route::get('/payment', [PaymentController::class, 'index']);       // Listar pagamentos
Route::post('/payment', [PaymentController::class, 'store']);      // Adicionar pagamento
Route::get('/payment/{id}', [PaymentController::class, 'show']);   // Buscar por ID
Route::put('/payment/{id}', [PaymentController::class, 'update']); // Atualizar pagamento

Route::post('/webhook/mercadopago', [WebhookController::class, 'handle']);