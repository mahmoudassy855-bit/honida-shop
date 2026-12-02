<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->string('category')->default('handkerchief'); // handkerchief | slippers
            $t->string('name');
            $t->text('description')->nullable();
            $t->unsignedInteger('price');
            $t->string('image')->nullable();
            $t->boolean('active')->default(true);
            $t->timestamps();
        });
        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('phone');
            $t->string('address');
            $t->text('notes')->nullable();
            $t->date('occasion_date')->nullable();
            $t->string('reference_image')->nullable();
            $t->json('items');
            $t->unsignedInteger('total');
            $t->string('status')->default('new'); // new | done | cancelled
            $t->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('orders');
        Schema::dropIfExists('products');
    }
};
