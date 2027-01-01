<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hr_announcement_categories', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('company_id');
            $t->string('name', 100);
            $t->boolean('active');
            $t->timestamps();
            $t->unique(['company_id', 'name']);
        });
        Schema::create('hr_announcements', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('company_id');
            $t->foreignId('category_id')->constrained('hr_announcement_categories')->restrictOnDelete();
            $t->string('title', 180);
            $t->text('message');
            $t->date('publish_date');
            $t->timestamps();
            $t->index(['company_id', 'publish_date']);
        });
        Schema::create('hr_announcement_recipients', function (Blueprint $t) {
            $t->foreignId('announcement_id')->constrained('hr_announcements')->cascadeOnDelete();
            $t->unsignedBigInteger('employee_id');
            $t->primary(['employee_id', 'announcement_id']);
        });
        Schema::create('hr_announcement_media', function (Blueprint $t) {
            $t->id();
            $t->foreignId('announcement_id')->constrained('hr_announcements')->cascadeOnDelete();
            $t->string('path');
            $t->string('name');
            $t->string('mime');
        });
    }

    public function down(): void
    {
        foreach (['media', 'recipients'] as $suffix) {
            Schema::dropIfExists('hr_announcement_'.$suffix);
        }
        Schema::dropIfExists('hr_announcements');
        Schema::dropIfExists('hr_announcement_categories');
    }
};
