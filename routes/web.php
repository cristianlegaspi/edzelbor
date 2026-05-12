<?php

use Illuminate\Support\Facades\Route;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;

// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('/', function () {
    return redirect('/admin/login');
});

Route::get('/transactions/{transaction}/pdf', function (Transaction $transaction) {
    $transaction->load('customer');

    $pdf = Pdf::loadView('pdf.transaction', [
        'transaction' => $transaction,
    ])->setPaper('a4', 'portrait');

    return $pdf->stream('transaction-' . $transaction->id . '.pdf');
})->name('transactions.pdf');