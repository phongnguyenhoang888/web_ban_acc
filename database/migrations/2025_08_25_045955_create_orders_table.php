<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void {
    Schema::create('orders', function (Blueprint $table) {
        $table->id();

        // Người mua - liên kết đến bảng users
        $table->unsignedBigInteger('user_id');
        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

        // Sản phẩm đã mua - liên kết đến bảng products
        $table->unsignedBigInteger('product_id');
        $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');

        // Giá bán
        $table->decimal('price', 12, 0);

        // Phương thức thanh toán (mặc định COD)
        $table->string('payment_method')->default('cod');

        // Mật khẩu acc (nếu có)
        $table->string('account_password');

        $table->timestamps();
    });
}

public function down(): void {
    Schema::dropIfExists('orders');
}

};
