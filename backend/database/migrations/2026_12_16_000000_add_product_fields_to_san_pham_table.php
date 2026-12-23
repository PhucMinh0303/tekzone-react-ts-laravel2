<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('san_pham')) {
            Schema::create('san_pham', function (Blueprint $table) {
                $table->string('ma_hang_hoa', 20)->primary();
                $table->string('ten_hang_hoa');
                $table->text('thong_so_ky_thuat')->nullable();
                $table->text('thong_tin_san_pham')->nullable();
                $table->decimal('gia_ca', 15, 2)->default(0);
                $table->integer('so_luong_trong_kho')->default(0);
                $table->string('trang_thai_mau_sac')->nullable();
                $table->string('hinh_anh')->nullable();
                $table->enum('the_loai', ['iphone', 'mac', 'ipad', 'watch', 'tai_nghe_loa', 'phu_kien']);
                $table->date('ngay_nhap_hang')->nullable();
                $table->date('ngay_xuat_hang')->nullable();
                $table->timestamps();
            });
        }

        Schema::table('san_pham', function (Blueprint $table) {
            if (! Schema::hasColumn('san_pham', 'status')) {
                $table->string('status', 20)->default('draft');
            }
            if (! Schema::hasColumn('san_pham', 'colors')) {
                $table->json('colors')->nullable();
            }
            if (! Schema::hasColumn('san_pham', 'images')) {
                $table->json('images')->nullable();
            }
        });
    }

    public function down(): void
    {
        $columns = array_values(array_filter(
            ['status', 'colors', 'images'],
            fn (string $column): bool => Schema::hasColumn('san_pham', $column)
        ));

        if ($columns !== []) {
            Schema::table('san_pham', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }
};
