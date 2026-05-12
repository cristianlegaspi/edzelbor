<?php

namespace App\Models;

use App\Models\Payment;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        
        'transaction_number',
        'customer_id',
        'date_ordered',
        'delivery_date',
        'supplier',
        'fuel_type',
        'liters',
        'freight',
        'cost_per_liter',
        'selling_per_liter',
        'collections',
        'ewt',
        'sub_total_cost',
        'with_freight',
        'selling_total',
        'net_income',
        'expenses',
        'total_paid',
        'balance',
        'ewt_rate',
    ];

    protected $casts = [
        'date_ordered' => 'date',
        'delivery_date' => 'date',
        'liters' => 'decimal:2',
        'freight' => 'decimal:2',
        'cost_per_liter' => 'decimal:2',
        'selling_per_liter' => 'decimal:2',
        'collections' => 'decimal:2',
        'ewt' => 'decimal:2',
        'sub_total_cost' => 'decimal:2',
        'with_freight' => 'decimal:2',
        'selling_total' => 'decimal:2',
        'net_income' => 'decimal:2',
        'expenses' => 'decimal:2',
        'total_paid' => 'decimal:2',
        'balance' => 'decimal:2',
        'ewt_rate' => 'decimal:4',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function updatePaymentTotals(): void
    {
        $totalPaid = $this->payments()->sum('amount');

        $this->update([
            'total_paid' => $totalPaid,
            'balance' => $this->selling_total - $totalPaid,
        ]);
    }

   protected static function booted(): void
{
    static::creating(function ($transaction) {
        if (blank($transaction->transaction_number)) {
            $nextId = (static::max('id') ?? 0) + 1;

            $transaction->transaction_number =
                'TRX-' . now()->format('Y') . '-' . str_pad($nextId, 5, '0', STR_PAD_LEFT);
        }
    });
}

}
