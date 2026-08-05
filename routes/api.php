<?php

use App\Http\Controllers\Api\MidtransCallback;
use Illuminate\Support\Facades\Route;

Route::post('/midtrans/callback', [MidtransCallback::class, 'callback']);
