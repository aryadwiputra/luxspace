<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TransactionRequest;
use App\Models\Transaction;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('user')->latest()->paginate(10);

        return view('pages.dashboard.transaction.index', compact('transactions'));
    }

    public function show(Transaction $transaction)
    {
        $transaction->load('items.product');

        return view('pages.dashboard.transaction.show', compact('transaction'));
    }

    public function edit(Transaction $transaction)
    {
        return view('pages.dashboard.transaction.edit', ['item' => $transaction]);
    }

    public function update(TransactionRequest $request, Transaction $transaction)
    {
        $transaction->update(['status' => $request->status]);

        return redirect()->route('dashboard.transaction.index')->with('success', 'Transaction updated.');
    }
}
