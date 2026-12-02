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
        Schema::table('topup_types', function (Blueprint $table) {
            $table->string('default_penerusan_bi_credit_account_number', 50)->nullable();
            $table->string('default_penerusan_bi_credit_account_name', 150)->nullable();
            $table->text('default_penerusan_bi_credit_description')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('topup_types', function (Blueprint $table) {
            $table->dropColumn([
                'default_penerusan_bi_credit_account_number',
                'default_penerusan_bi_credit_account_name',
                'default_penerusan_bi_credit_description',
            ]);
        });
    }
};