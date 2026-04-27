<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();

        Schema::create('payments', function (Blueprint $table) {
            $table->id('payment_id');
            $table->unsignedBigInteger('appointment_id');
            $table->decimal('amount', 8, 2);
            $table->enum('payment_method', ['Cash', 'GCash', 'Card'])->default('Cash');
            $table->enum('status', ['Paid', 'Unpaid'])->default('Unpaid');
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};