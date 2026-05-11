<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('currency_history', function (Blueprint $table) {
            $table->id();
            $table->string('currency_code', 3);
            $table->foreignId('bank_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('avg_buy_rate', 10, 4)->nullable();
            $table->decimal('avg_sell_rate', 10, 4)->nullable();
            $table->decimal('nbu_rate', 10, 4)->nullable();
            $table->decimal('min_buy_rate', 10, 4)->nullable();
            $table->decimal('max_buy_rate', 10, 4)->nullable();
            $table->decimal('min_sell_rate', 10, 4)->nullable();
            $table->decimal('max_sell_rate', 10, 4)->nullable();
            $table->date('snapshot_date');
            $table->timestamps();

            $table->foreign('currency_code')
                ->references('code')
                ->on('currencies')
                ->cascadeOnDelete();

            $table->unique(['currency_code', 'bank_id', 'snapshot_date']);
            $table->index(['currency_code', 'snapshot_date']);
            $table->index('snapshot_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('currency_history');
    }
};
