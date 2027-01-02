<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hr_documents', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('employee_id')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->string('kind', 16);
            $table->boolean('is_template')->default(false);
            $table->string('title', 160);
            $table->string('period', 7)->nullable();
            $table->longText('content');
            $table->unsignedInteger('revision')->default(1);
            $table->timestamps();
            $table->index(['company_id', 'updated_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hr_documents');
    }
};
