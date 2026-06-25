<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();

            $table->string('code')->unique();

            $table->enum('discount_type', [
                'percent',
                'fixed'
            ]);

            $table->decimal('discount_value', 10, 2);

            $table->decimal('min_order', 12, 2)
                ->default(0);

            $table->dateTime('expires_at');

            $table->integer('usage_limit')
                ->default(0);

            $table->integer('used_count')
                ->default(0);

            $table->timestamps();

            $table->index('expires_at');
            $table->index('discount_type');
            $table->index(['expires_at', 'used_count']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
