<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPurchaseFieldsToPurchasesTable extends Migration
{
    public function up()
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->unsignedInteger('quantity')->default(1)->after('price');
            $table->string('payment_method')->after('quantity');
            $table->string('address')->after('payment_method');
            $table->string('note', 500)->nullable()->after('address');
        });
    }

    public function down()
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->dropColumn(['quantity', 'payment_method', 'address', 'note']);
        });
    }
}
