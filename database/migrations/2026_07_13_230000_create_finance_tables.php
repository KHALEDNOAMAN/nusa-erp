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
        // 1. Accounts Table (e.g. Cash, Bank BCA, Bank Mandiri, etc.)
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->string('name', 100);
            $table->enum('type', ['cash', 'bank', 'credit'])->default('cash');
            $table->decimal('balance', 14, 2)->default(0.00);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['tenant_id']);
        });

        // 2. Transaction Categories Table (for income/expense grouping)
        Schema::create('transaction_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->string('name', 100);
            $table->enum('type', ['income', 'expense']);
            $table->string('color', 7)->default('#3b82f6'); // HEX code
            $table->timestamps();

            $table->index(['tenant_id', 'type']);
        });

        // 3. Transactions Table (actual ledger transactions)
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->foreignId('account_id')->constrained('accounts')->onDelete('restrict');
            $table->foreignId('category_id')->nullable()->constrained('transaction_categories')->onDelete('set null');
            $table->enum('type', ['income', 'expense']);
            $table->decimal('amount', 14, 2);
            $table->text('description')->nullable();
            $table->string('reference_type', 100)->nullable(); // e.g. SaleOrder, PurchaseOrder
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->date('transaction_date');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            $table->index(['tenant_id', 'transaction_date']);
            $table->index(['reference_type', 'reference_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('transaction_categories');
        Schema::dropIfExists('accounts');
    }
};
