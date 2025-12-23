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
        Schema::create('machineries', function (Blueprint $table) {
            $table->bigIncrements('machinery_product_id');
            $table->string('machinery_product_image', 50)->nullable();
            $table->string('machinery_product_name', 50)->nullable();
            $table->string('machinery_product_Details', 200)->nullable();
            $table->double('machinery_product_price', 50)->nullable();
            $table->DATE('machinery_post_date', 6)->nullable();
            $table->string('machinery_product_slug', 30)->nullable();
            $table->integer('machinery_product_creator')->nullable();
            $table->integer('machinery_product_editor')->nullable();
            $table->integer('machinery_product_status')->default(1);
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('machineries');
    }
};
