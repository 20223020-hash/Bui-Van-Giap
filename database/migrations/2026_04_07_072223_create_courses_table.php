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
       Schema::create('courses', function (Blueprint $table) {
    $table->id(); // khóa chính

    $table->string('name'); // tên khóa học

    $table->string('slug')->unique(); 
    // slug: url thân thiện (vd: khoa-hoc-laravel)

    $table->decimal('price', 10, 2); 
    // giá: tối đa 10 số, 2 số thập phân

    $table->text('description')->nullable(); 
    // mô tả (có thể để trống)

    $table->string('image')->nullable(); 
    // đường dẫn ảnh

    $table->enum('status', ['draft', 'published'])->default('draft'); 
    // trạng thái

    $table->softDeletes(); 
    // xóa mềm (rất quan trọng)

    $table->timestamps(); 
    // created_at + updated_at
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
