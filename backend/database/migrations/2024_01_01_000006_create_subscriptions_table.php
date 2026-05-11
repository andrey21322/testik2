<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('bank_id')->nullable()->constrained()->nullOnDelete();
            $table->string('currency_code', 3)->nullable();
            $table->boolean('email_notifications')->default(true);
            $table->decimal('threshold', 5, 2)->default(5.00);
            $table->timestamps();

            $table->foreign('currency_code')
                ->references('code')
                ->on('currencies')
                ->nullOnDelete();

            $table->unique(['user_id', 'bank_id', 'currency_code']);
            $table->index(['user_id', 'email_notifications']);
            $table->index('currency_code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
