<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('code')->nullable()->unique();
            $table->string('category', 30)->nullable()->index();
            $table->unsignedInteger('stock')->default(0);
            $table->string('status', 20)->default('draft');
            $table->longText('description')->nullable();
            $table->json('specifications')->nullable();
            $table->json('colors')->nullable();
            $table->json('images')->nullable();
            $table->date('exit_date')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique(['code']);
            $table->dropIndex(['category']);
            $table->dropColumn([
                'code',
                'category',
                'stock',
                'status',
                'description',
                'specifications',
                'colors',
                'images',
                'exit_date',
            ]);
        });
    }
};
