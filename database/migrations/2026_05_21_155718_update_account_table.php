<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::table('accounts', function (Blueprint $table) {
            $table->renameColumn('subtitute_start_at', 'substitute_start_at');
            $table->renameColumn('subtitute_end_at', 'substitute_end_at');
        });
    }

    public function down(): void
    {
        Schema::table('accounts', function (Blueprint $table) {
            $table->renameColumn('substitute_start_at', 'subtitute_start_at');
            $table->renameColumn('substitute_end_at', 'subtitute_end_at');
        });
    }
};
