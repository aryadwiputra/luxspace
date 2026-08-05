<?php

namespace App\Http\Controllers\Api;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Notification;

class MidtransCallback extends Controller
{
    public function callback(Request $request): JsonResponse
    {
        Config::$serverKey = config('services.midtrans.serverKey');
        Config::$isProduction = config('services.midtrans.isProduction');

        $notification = new Notification;

        $transactionStatus = $notification->transaction_status;
        $paymentType = $notification->payment_type;
        $fraudStatus = $notification->fraud_status ?? null;
        $orderId = $notification->order_id;

        $transaction = Transaction::where('order_id', $orderId)->firstOrFail();

        $status = match (true) {
            $transactionStatus === 'capture' && $paymentType === 'credit_card' && $fraudStatus === 'challenge' => OrderStatus::PENDING,
            $transactionStatus === 'capture' && $paymentType === 'credit_card' => OrderStatus::SUCCESS,
            $transactionStatus === 'settlement' => OrderStatus::SUCCESS,
            $transactionStatus === 'pending' => OrderStatus::PENDING,
            in_array($transactionStatus, ['deny', 'expire', 'cancel']) => OrderStatus::CANCELLED,
            default => OrderStatus::PENDING,
        };

        $transaction->update(['status' => $status]);

        return response()->json(['meta' => ['code' => 200, 'message' => 'Midtrans Notification Success']]);
    }
}
