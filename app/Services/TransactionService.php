<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class TransactionService
{
    public function create($order, $type, $data)
    {
        $payment_gateway_code = $data->payment_gateway_code ?? null;
        $description = $data->description ?? null;
        $processed_by = $data->processed_by ?? null;
        $proof_image = $data->proof_image ?? null;
        $status = $data->status ?? Transaction::STATUS_SUCCESS;

        $dataCreate = [
            'order_id' => $order->id,
            'transaction_code' => $this->generateCode($type),
            'type' => $type,
            'amount' => $order->total_amount,
            'payment_method' => $order->payment_method,
            'status' => $status,
            'payment_gateway_code' =>  $payment_gateway_code,
            'description' => $description,
            'processed_by' => $processed_by,
            'proof_image' => $proof_image,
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
}
