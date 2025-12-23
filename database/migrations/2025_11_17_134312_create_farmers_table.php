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
        Schema::create('farmers', function (Blueprint $table) {
            $table->bigIncrements('farmer_product_id');
            $table->string('farmer_product_image', 50)->nullable();
            $table->string('farmer_product_name', 50)->nullable();
            $table->string('farmer_product_Details', 200)->nullable();
            $table->double('farmer_product_price', 50)->nullable();
            $table->string('farmer_phone_number', 20)->nullable();
            $table->DATE('farmer_post_date', 20)->nullable();
            $table->string('farmer_product_slug', 30)->nullable();
            $table->integer('farmer_product_creator')->nullable();
            $table->integer('farmer_product_editor')->nullable();
            $table->integer('farmer_product_status')->default(1);
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('farmers');
    }
};
