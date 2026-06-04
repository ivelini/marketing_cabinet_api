<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::table('accounts', function (Blueprint $table) {
            $table->dropColumn('direct_id');
            $table->string('name')->nullable();
            $table->integer('billing_account_id')->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('accounts', function (Blueprint $table) {
            $table->string('direct_id')->nullable();
            $table->dropColumn('name');
            $table->dropColumn('billing_account_id');
        });
    }
};
