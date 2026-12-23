<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public const CATEGORIES = ['iphone', 'mac', 'ipad', 'watch', 'headphone', 'accessories'];

    protected $table = 'san_pham';

    protected $primaryKey = 'ma_hang_hoa';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'ma_hang_hoa',
        'code',
        'ten_hang_hoa',
        'name',
        'the_loai',
        'category',
        'gia_ca',
        'price',
        'so_luong_trong_kho',
        'stock',
        'status',
        'thong_so_ky_thuat',
        'specifications',
        'thong_tin_san_pham',
        'description',
        'colors',
        'images',
        'hinh_anh',
        'ngay_nhap_hang',
        'ngay_xuat_hang',
        'exit_date',
    ];

    protected $casts = [
        'ngay_nhap_hang' => 'date',
        'ngay_xuat_hang' => 'date',
        'gia_ca' => 'decimal:2',
        'so_luong_trong_kho' => 'integer',
        'colors' => 'array',
    ];

    protected $appends = [
        'id',
        'code',
        'name',
        'category',
        'price',
        'stock',
        'description',
        'specifications',
        'images',
        'exit_date',
    ];

    protected $hidden = [
        'ma_hang_hoa',
        'ten_hang_hoa',
        'the_loai',
        'gia_ca',
        'so_luong_trong_kho',
        'thong_so_ky_thuat',
        'thong_tin_san_pham',
        'trang_thai_mau_sac',
        'hinh_anh',
        'ngay_nhap_hang',
        'ngay_xuat_hang',
    ];

    public function getIdAttribute(): ?string
    {
        return $this->attributes['ma_hang_hoa'] ?? null;
    }

    public function getCodeAttribute(): ?string
    {
        return $this->attributes['ma_hang_hoa'] ?? null;
    }

    public function setCodeAttribute(string $value): void
    {
        $this->attributes['ma_hang_hoa'] = $value;
    }

    public function getNameAttribute(): ?string
    {
        return $this->attributes['ten_hang_hoa'] ?? null;
    }

    public function setNameAttribute(string $value): void
    {
        $this->attributes['ten_hang_hoa'] = $value;
    }

    public function getCategoryAttribute(): ?string
    {
        $category = $this->attributes['the_loai'] ?? null;

        return match ($category) {
            'tai_nghe', 'tai_nghe_loa' => 'headphone',
            'phu_kien' => 'accessories',
            default => $category,
        };
    }

    public function setCategoryAttribute(string $value): void
    {
        $this->attributes['the_loai'] = match ($value) {
            'headphone' => 'tai_nghe_loa',
            'accessories' => 'phu_kien',
            default => $value,
        };
    }

    public function getPriceAttribute(): ?string
    {
        return $this->attributes['gia_ca'] ?? null;
    }

    public function setPriceAttribute(string|int|float $value): void
    {
        $this->attributes['gia_ca'] = $value;
    }

    public function getStockAttribute(): int
    {
        return (int) ($this->attributes['so_luong_trong_kho'] ?? 0);
    }

    public function setStockAttribute(int|string $value): void
    {
        $this->attributes['so_luong_trong_kho'] = $value;
    }

    public function getDescriptionAttribute(): ?string
    {
        return $this->attributes['thong_tin_san_pham'] ?? null;
    }

    public function setDescriptionAttribute(?string $value): void
    {
        $this->attributes['thong_tin_san_pham'] = $value;
    }

    public function getSpecificationsAttribute(): array
    {
        $value = $this->attributes['thong_so_ky_thuat'] ?? null;
        $specifications = json_decode($value ?? '', true);

        if (\is_array($specifications)) {
            return $specifications;
        }

        return $value ? [['name' => 'Thông số kỹ thuật', 'value' => $value]] : [];
    }

    public function setSpecificationsAttribute(array $value): void
    {
        $this->attributes['thong_so_ky_thuat'] = json_encode(
            $value,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
        );
    }

    public function getImagesAttribute(): array
    {
        $images = json_decode($this->attributes['images'] ?? '', true);

        if (\is_array($images) && $images !== []) {
            return $images;
        }

        $image = $this->attributes['hinh_anh'] ?? null;

        return $image ? [$image] : [];
    }

    public function setImagesAttribute(array $value): void
    {
        $images = array_values($value);
        $this->attributes['images'] = json_encode(
            $images,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
        );
        $this->attributes['hinh_anh'] = $images[0] ?? null;
    }

    public function getExitDateAttribute(): mixed
    {
        return $this->getAttribute('ngay_xuat_hang');
    }

    public function setExitDateAttribute(mixed $value): void
    {
        $this->attributes['ngay_xuat_hang'] = $value;
    }
}
