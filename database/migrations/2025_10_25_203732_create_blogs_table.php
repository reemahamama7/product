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
        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            
            $table->string('title');                         // عنوان المقال
            $table->string('slug')->unique();                // رابط فريد
            $table->text('excerpt')->nullable();             // ملخص
            $table->longText('content');                     // محتوى المقال
            $table->string('image')->nullable();             // صورة المقال
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete(); // الفئة
            $table->string('author')->default('Admin');      // الكاتب
            $table->boolean('is_published')->default(false); // منشور أو لا
            $table->timestamp('published_at')->nullable();   // تاريخ النشر
       
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blogs');
    }
};