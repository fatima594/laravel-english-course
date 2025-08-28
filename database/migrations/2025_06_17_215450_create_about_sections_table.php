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
        Schema::create('about_sections', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Empowering Minds, Shaping Futures
            $table->text('description'); // الوصف الرئيسي
            $table->integer('years')->default(0); // Years
            $table->integer('students')->default(0); // Students
            $table->integer('faculty')->nullable()->default(0); // Allow null and default to 0
            $table->string('signature_image')->nullable(); // صورة التوقيع
            $table->string('signature_name')->nullable(); // اسم الشخص (مثال: Dr. Elizabeth Morgan)
            $table->string('signature_title')->nullable(); // المسمى الوظيفي (Principal)
            $table->string('image_top')->nullable(); // الصورة العلوية
            $table->string('image_bottom')->nullable(); // الصورة السفلية
            $table->text('mission')->nullable(); // النص الخاص بـ Our Mission
            $table->text('vision')->nullable(); // النص الخاص بـ Our Vision
            $table->text('values')->nullable(); // النص الخاص بـ Our Values
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('about_sections');
    }
};
