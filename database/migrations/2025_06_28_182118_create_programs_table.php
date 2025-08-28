<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // عنوان الدورة مثل: Beginner Level
            $table->text('description'); // وصف تفصيلي للدورة
            $table->string('level'); // مثل: beginner, intermediate, advanced
            $table->string('duration'); // مثل: 3 Months
            $table->string('start_dates')->nullable(); // مثل: Anytime, Fall Only
            $table->string('image_path')->nullable(); // مسار الصورة (image)
            $table->boolean('is_active')->default(true); // لتفعيل/تعطيل الدورة
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->timestamps(); // created_at, updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
