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
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->string('id_stock_movement', 20)->primary();

            $table->string('id_product', 20);
            $table->string('id_user', 20)->nullable(); // <-- nullable
            $table->enum('type_movement', ['in', 'out']);
            $table->integer('qty_movement');
            $table->string('ref_movement')->nullable();
            $table->date('date_movement')->nullable();
            $table->timestamps();

            $table->foreign('id_product')
                ->references('id_product')
                ->on('products')
                ->cascadeOnDelete(); // boleh cascade, atau dibiarkan nanti

            $table->foreign('id_user')
                ->references('id_user')
                ->on('users')
                ->nullOnDelete(); // <-- di-set NULL kalau user dihapus
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
