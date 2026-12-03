<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0808_supply', function (Blueprint $table) {
            $table->id();
            $table->string('sku_code');
            $table->boolean('preferred')->default(false);
            $table->string('warehouse_name');
            $table->text('supply_note')->nullable();
            $table->string('tax_number');
            $table->string('currency_code');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0808_supply');
    }
};
