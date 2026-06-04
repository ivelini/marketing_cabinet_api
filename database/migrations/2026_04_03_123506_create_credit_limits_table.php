<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('credit_limits', function (Blueprint $table) {
            $table->id();
            $table->string('contract_number');
            $table->integer('limit_spent');
            $table->integer('limit');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('credit_limits');
    }
};
