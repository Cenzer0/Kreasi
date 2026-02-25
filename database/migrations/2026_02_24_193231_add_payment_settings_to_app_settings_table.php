<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('app_settings', function (Blueprint $table) {
            $table->string('bank_name_1')->nullable();
            $table->string('bank_account_1')->nullable();
            $table->string('bank_holder_1')->nullable();
            $table->string('bank_name_2')->nullable();
            $table->string('bank_account_2')->nullable();
            $table->string('bank_holder_2')->nullable();
            $table->text('payment_instructions')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('app_settings', function (Blueprint $table) {
            $table->dropColumn([
                'bank_name_1', 'bank_account_1', 'bank_holder_1',
                'bank_name_2', 'bank_account_2', 'bank_holder_2',
                'payment_instructions',
            ]);
        });
    }
};
