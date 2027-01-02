<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hr_document_categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id');
            $table->string('name', 100);
            $table->boolean('status')->default(true);
            $table->timestamps();
            $table->unique(['company_id', 'name']);
        });
        Schema::table('hr_documents', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->constrained('hr_document_categories');
        });
    }

    public function down(): void
    {
        Schema::table('hr_documents', function (Blueprint $table) {
            $table->dropConstrainedForeignId('category_id');
        });
        Schema::dropIfExists('hr_document_categories');
    }
};
