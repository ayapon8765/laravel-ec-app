<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateItemsTable extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id');
            $table->string('name', 100);
            $table->integer('price');
            $table->text('description')->nullable();
            $table->tinyInteger('condition')->default(0);
            $table->string('image_path', 255)->nullable();
            $table->tinyInteger('status')->default(0); // 0=販売中 / 1=売却済
            $table->timestamps();

            // 外部キー
            $table->foreign('user_id')
                ->references('id')->on('users')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
}
