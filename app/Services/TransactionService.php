<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class TransactionService
{
    public function create($order, $user, $type, $status = Transaction::STATUS_SUCCESS, $payment_gateway_code = null, $description = null)
    {
        
        if (empty($payment_gateway_code)) {
            $payment_gateway_code = "MANUAL_BANK_" . $order->order_code . "_" . $user->id;
        }
        if (empty($description)) {
            $description = "{$user->type} {$user->name} duyệt thủ công (Bank Transfer)";
        }

        $dataCreate = [
            'order_id' => $order->id,
            'transaction_code' => $this->generateCode($type),
            'type' => $type,
            'amount' => $order->total_amount,
            'payment_method' => $order->payment_method,
            'status' => $status,
            'payment_gateway_code' =>  $payment_gateway_code,
            'description' => $description
        ];

        return Transaction::create($dataCreate);
    }

    protected function generateCode($type)
    {
        do {
            $transactionCode = Transaction::prefixTransactionCode($type) . date('dmy') . 'U' . Auth::id()  . strtoupper(Str::random(4));
        } while (Transaction::where('transaction_code', $transactionCode)->exists());
        return $transactionCode;
    }

    protected function handlePaymentGatewayCode($payment_method, $order_code, $user)
    {
        $gatewayCode = "";
        if ($payment_method == Payment::METHOD_BANK) {
            $gatewayCode =  "MANUAL_BANK_" . $order_code . "_" . $user->id;
        }

        return $gatewayCode;
    }
}
