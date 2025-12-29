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
        Schema::create('brands', function (Blueprint $table) {
            $table->id();
            $table->string('name_en'); // اسم بالإنجليزي
            $table->string('name_ar'); // اسم بالعربي
            $table->string('logo')->nullable(); // رابط أو مسار صورة اللوغو
            $table->boolean('is_active')->default(true); // لتفعيل/إلغاء الماركة
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('brands');
    }
};