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
        Schema::create('products', function (Blueprint $table) {
            $table->string('id_product', 20)->primary();

            // id_user boleh kosong, karena nanti kalau user dihapus akan di-set NULL
            $table->string('id_user', 20)->nullable();

            $table->string('id_category', 20)->nullable();
            $table->string('name_product');
            $table->integer('purchase_price')->nullable();
            $table->integer('selling_price')->nullable();
            $table->integer('stock_product')->default(0);
            $table->string('unit_product')->default('pcs');
            $table->string('photo_product')->nullable();
            $table->text('desc_product')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // FOREIGN KEY opsional, tapi kalau pakai → gunakan nullOnDelete()
            $table->foreign('id_user')
                ->references('id_user')
                ->on('users')
                ->nullOnDelete();

            $table->foreign('id_category')
                ->references('id_category')
                ->on('categories')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
