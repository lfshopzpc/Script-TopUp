<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->string('code')->unique();
            $table->string('brand')->index();
            $table->string('product_name');
            $table->string('category')->index();
            $table->string('type')->index();

            $table->unsignedBigInteger('provider_price');
            $table->unsignedBigInteger('profit');
            $table->unsignedBigInteger('selling_price');

            $table->text('description')->nullable();

            $table->string('provider_name')->index();

            $table->enum('status', ['active', 'inactive'])->default('active');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
