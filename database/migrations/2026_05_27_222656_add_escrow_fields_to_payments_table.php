<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->foreignId('tutor_id')->nullable()->constrained('users');
            $table->decimal('admin_amount', 10, 2)->default(0);
            $table->decimal('tutor_amount', 10, 2)->default(0);
            $table->enum('escrow_status', ['holding', 'released', 'refunded'])->default('holding');
            $table->timestamp('released_at')->nullable();
            $table->string('notchpay_reference')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn([
                'tutor_id',
                'admin_amount',
                'tutor_amount',
                'escrow_status',
                'released_at',
                'notchpay_reference',
            ]);
        });
    }
};