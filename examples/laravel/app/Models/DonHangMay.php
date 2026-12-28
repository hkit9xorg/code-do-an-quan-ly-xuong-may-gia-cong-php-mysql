<?php
// Code mẫu minh họa cấu trúc đồ án để tham khảo cách tổ chức thư mục, không phải source đầy đủ của sản phẩm. Bản đầy đủ kèm báo cáo Word, slide và hướng dẫn cài đặt xem tại https://hotrolaptrinh.github.io/

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonHangMay extends Model
{
    use HasFactory;

    protected $table = 'don_hang_mays';

    protected $fillable = [
        'ten',
        'mo_ta',
        'gia',
        'so_luong',
        'trang_thai',
    ];

    protected $casts = [
        'gia' => 'decimal:2',
        'so_luong' => 'integer',
        'trang_thai' => 'boolean',
    ];

    public function scopeTimKiem(Builder $query, ?string $tuKhoa): Builder
    {
        if (! $tuKhoa) {
            return $query;
        }

        return $query->where('ten', 'like', '%' . $tuKhoa . '%')
            ->orWhere('mo_ta', 'like', '%' . $tuKhoa . '%');
    }

    public function scopeDangHoatDong(Builder $query): Builder
    {
        return $query->where('trang_thai', true);
    }

    public function getGiaDinhDangAttribute(): string
    {
        return number_format((float) $this->gia, 0, ',', '.') . 'đ';
    }
}
