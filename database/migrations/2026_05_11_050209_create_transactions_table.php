<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();

            $table->date('date_ordered');
            $table->date('delivery_date')->nullable();

            $table->string('supplier')->nullable();
            $table->string('fuel_type');

            $table->decimal('liters', 12, 2)->default(0);
            $table->decimal('freight', 12, 2)->default(0);

            $table->decimal('cost_per_liter', 12, 2)->default(0);
            $table->decimal('selling_per_liter', 12, 2)->default(0);

            $table->decimal('collections', 12, 2)->default(0);
            $table->decimal('ewt', 12, 2)->default(0);

            $table->decimal('sub_total_cost', 12, 2)->default(0);
            $table->decimal('with_freight', 12, 2)->default(0);
            $table->decimal('selling_total', 12, 2)->default(0);
            $table->decimal('net_income', 12, 2)->default(0);
            $table->decimal('expenses', 12, 2)->default(0);


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
