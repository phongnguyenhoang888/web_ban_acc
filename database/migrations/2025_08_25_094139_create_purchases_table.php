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
        Schema::create('lich_su_mua', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // liên kết User
            $table->foreignId('product_id')->constrained()->onDelete('cascade'); // liên kết Product
            $table->string('payment_method'); // cod, momo, vnpay, so_du
            $table->bigInteger('price');      // giá sản phẩm lúc mua
            $table->string('account_password')->nullable(); // mật khẩu sản phẩm nếu có
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lich_su_mua');
    }
};
