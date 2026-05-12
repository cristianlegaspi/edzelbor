<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'transaction_id',
        'payment_date',
        'amount',
        'payment_method',
        'check_number',
        'bank_name',
        'reference_no',
        'remarks',
    ];

    protected static function booted(): void
    {
        static::saved(function (Payment $payment) {
            $payment->transaction?->updatePaymentTotals();
        });

        static::deleted(function (Payment $payment) {
            $payment->transaction?->updatePaymentTotals();
        });
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}
