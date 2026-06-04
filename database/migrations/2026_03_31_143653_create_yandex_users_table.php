<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('yandex_clients', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('login')->unique()->nullable();
            $table->bigInteger('financial_operations_count')->default(0);
            $table->string('access_token');
            $table->string('refresh_token');
            $table->timestamp('expires_in');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('yandex_clients');
    }
};
