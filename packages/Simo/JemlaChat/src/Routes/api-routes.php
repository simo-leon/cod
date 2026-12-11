<?php

use Illuminate\Support\Facades\Route;
use Simo\JemlaChat\Http\Controllers\JemlaChatController;

/*
 * Customer chatbot endpoint. Registered by JemlaChatServiceProvider
 * under the `api` prefix, so the full path is POST /api/jemla-chat.
 * No auth: the widget calls it from the shop. The controller rate
 * limits per IP and the service never invents product facts.
 */
Route::post('jemla-chat', JemlaChatController::class)
    ->name('api.jemla-chat');
