<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::dropIfExists('project_user');
        Schema::dropIfExists('project_budgets');
        Schema::dropIfExists('projects');
        Schema::dropIfExists('account_user');
    }

    public function down(): void
    {
    }
};
