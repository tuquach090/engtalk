<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use App\Models\Transaction;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with('order', 'admin');
        $PaymentClass = Payment::class;
        $TrasactionClass = Transaction::class;
        $methods = Payment::methods();

        if ($request->filled('keyword')) {
            $keyword = $request->input('keyword');
            $query->where(function ($q) use ($keyword) {
                $q->where('transaction_code', 'like', "%{$keyword}%")
                    ->orWhere('payment_gateway_code', 'like', "%{$keyword}%")
                    ->orWhereHas('order', function ($orderQuery) use ($keyword) {
                        $orderQuery->where('order_code', 'like', "%{$keyword}%")
                            ->orWhere('user_email', 'like', "%{$keyword}%")
                            ->orWhere('user_name', 'like', "%{$keyword}%");
                    });
            });
        }
        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', 'like', "%{$request->input('payment_method')}%");
        }

        $transactions = $query->latest()->paginate(12)->withQueryString();


        return view('admin.transactions.index', compact('transactions', 'PaymentClass', 'methods', 'TrasactionClass'));
    }

    public function detail(Transaction $transaction)
    {
        $transaction->load('order');
        $PaymentClass = Payment::class;
        return view('admin.transactions.detail', compact('transaction', 'PaymentClass'));
    }
}
