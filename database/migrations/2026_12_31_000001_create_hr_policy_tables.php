<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('hr_policy_categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id');
            $table->string('name', 100);
            $table->boolean('status')->default(true);
            $table->timestamps();
            $table->unique(['company_id', 'name']);
        });
        Schema::create('hr_policies', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->index();
            $table->foreignId('category_id')->constrained('hr_policy_categories');
            $table->string('title', 180);
            $table->string('path');
            $table->unsignedBigInteger('created_by');
            $table->timestamps();
        });
        Schema::create('hr_policy_employees', function (Blueprint $table) {
            $table->foreignId('policy_id')->constrained('hr_policies')->cascadeOnDelete();
            $table->unsignedBigInteger('employee_id')->index();
            $table->primary(['policy_id', 'employee_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hr_policy_employees');
        Schema::dropIfExists('hr_policies');
        Schema::dropIfExists('hr_policy_categories');
    }
};
