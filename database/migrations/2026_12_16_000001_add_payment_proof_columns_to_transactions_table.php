<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (!Schema::hasColumn('transactions', 'payment_category')) {
                $table->string('payment_category', 30)->default('ewallet')->after('payment_method');
            }
            if (!Schema::hasColumn('transactions', 'payment_channel')) {
                $table->string('payment_channel', 30)->default('qris')->after('payment_category');
            }
            if (!Schema::hasColumn('transactions', 'payment_proof')) {
                $table->string('payment_proof')->nullable()->after('payment_channel');
            }
            if (!Schema::hasColumn('transactions', 'proof_uploaded_at')) {
                $table->timestamp('proof_uploaded_at')->nullable()->after('payment_proof');
            }
            if (!Schema::hasColumn('transactions', 'sender_name')) {
                $table->string('sender_name', 120)->nullable()->after('proof_uploaded_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $drop = [];
            foreach (['sender_name', 'proof_uploaded_at', 'payment_proof', 'payment_channel', 'payment_category'] as $col) {
                if (Schema::hasColumn('transactions', $col)) {
                    $drop[] = $col;
                }
            }
            if (!empty($drop)) {
                $table->dropColumn($drop);
            }
        });
    }
};
