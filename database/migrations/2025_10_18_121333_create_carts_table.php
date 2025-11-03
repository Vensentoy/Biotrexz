<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('carts', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->integer('product_id');
        $table->string('product_name');
        $table->decimal('price', 8, 2);
        $table->string('color')->nullable();
        $table->string('size')->nullable();
        $table->integer('quantity')->default(1);
        $table->string('image')->nullable();
        $table->timestamps();
    });
}

};
