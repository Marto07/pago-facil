<?php

use App\Http\Controllers\WebHooks\MercadoPagoWebHookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


//mercadopago webhook (without auth middleware because MercadoPago needs to access it without authentication)
Route::post('/webhook/mercadopago', MercadoPagoWebHookController::class)->name('mercadopago.webhook');
