<?php
// Code mẫu minh họa cấu trúc đồ án để tham khảo cách tổ chức thư mục, không phải source đầy đủ của sản phẩm. Bản đầy đủ kèm báo cáo Word, slide và hướng dẫn cài đặt xem tại https://hotrolaptrinh.github.io/

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('don_hang_mays', function (Blueprint $table) {
            $table->id();
            $table->string('ten');
            $table->text('mo_ta')->nullable();
            $table->decimal('gia', 15, 2)->default(0);
            $table->unsignedInteger('so_luong')->default(0);
            $table->boolean('trang_thai')->default(true);
            $table->timestamps();
            $table->index('ten');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('don_hang_mays');
    }
};
