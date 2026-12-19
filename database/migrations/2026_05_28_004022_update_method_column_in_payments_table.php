<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->enum('method', [
                'credit_card',
                'debit_card',
                'paypal',
                'bank',
                'mobile_money',
            ])->default('mobile_money')->change();
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->enum('method', [
                'credit_card',
                'debit_card',
                'paypal',
                'bank',
            ])->default('credit_card')->change();
        });
    }
};