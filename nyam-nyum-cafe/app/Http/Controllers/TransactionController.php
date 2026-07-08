<?php

namespace App\Http\Controllers;

use App\Models\Transaction;

class TransactionController extends Controller
{
    public function receipt(Transaction $transaction)
    {
        $transaction->load('details.product');

        return view('transactions.receipt', compact('transaction'));
    }
}