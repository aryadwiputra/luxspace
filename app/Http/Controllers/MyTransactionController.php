<?php

namespace App\Http\Controllers;

use App\Models\Transaction;

class MyTransactionController extends Controller
{
    public function index()
    {
        $transactions = auth()->user()->transactions()->latest()->paginate(10);

        return view('pages.dashboard.transaction.index', compact('transactions'));
    }

    public function show(Transaction $myTransaction)
    {
        $myTransaction->load('items.product');

        return view('pages.dashboard.transaction.show', ['transaction' => $myTransaction]);
    }
}
