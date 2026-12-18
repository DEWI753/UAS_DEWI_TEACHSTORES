<?php
namespace App\Http\Controllers;
use App\Models\Transaction;
class TransactionReceiptController extends Controller
{
    public function show(Transaction $transaction) {
        return view('receipt',['transaction'=>$transaction->load('items')]);
    }
}
