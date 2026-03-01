<?php

declare(strict_types=1);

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
        Schema::create('static_pairs', function (Blueprint $table) {
            $table->string('currency_from_code');
            $table->string('currency_to_code');
            $table->string('rate')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrentOnUpdate()->nullable();
            $table->softDeletes();

            $table->foreign('currency_from_code')->references('code')->on('currencies')->cascadeOnDelete();
            $table->foreign('currency_to_code')->references('code')->on('currencies')->cascadeOnDelete();
            $table->primary(['currency_from_code', 'currency_to_code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('static_pairs');
    }
};
