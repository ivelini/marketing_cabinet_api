<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->integer('amount')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });

        DB::table('transactions')
            ->update([
                'amount' => DB::raw('value'),
            ]);

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn('value');

        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->integer('value')->nullable();

        });

        DB::table('transactions')
            ->update([
                'value' => DB::raw('amount'),
            ]);

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn('amount');
            $table->dropColumn('created_at');
            $table->dropColumn('updated_at');
        });
    }
};
