<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('transactions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
    $table->foreignId('magazine_id')->constrained('magazines')->onDelete('cascade');
    $table->integer('quantity');
    $table->decimal('admin_fee', 10, 2)->default(0);
    $table->decimal('total_price', 10, 2);
    $table->string('payment_status')->default('pending'); // pending, paid, cancelled
    $table->string('payment_method')->nullable(); // e.g. transfer, cod, e-wallet
    $table->softDeletes();
    $table->timestamps();
});
    }

    public function down(): void {
        Schema::dropIfExists('transactions');
    }
};
