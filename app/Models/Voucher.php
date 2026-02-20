<?php

namespace App\Models;

use App\Helpers\NumberHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

class Voucher extends Model
{
    use HasFactory, SoftDeletes;
    const TYPE_PERCENT = 'percent';
    const TYPE_FIXED   = 'fixed';


    /**
     * Các trường được phép gán giá trị hàng loạt (Mass Assignment)
     */
    protected $fillable = [
        'code',                 // Mã voucher
        'name',                 // Tên chương trình
        'description',          // Mô tả
        'discount_type',        // Loại giảm: percent/fixed
        'discount_value',       // Giá trị giảm
        'min_order_value',      // Đơn tối thiểu
        'max_discount_amount',  // Giảm tối đa (cho %)
        'usage_limit',          // Tổng lượt dùng tối đa
        'usage_count',          // Số lượt đã dùng
        'user_limit',           // Giới hạn cho mỗi user
        'start_date',           // Ngày bắt đầu
        'end_date',             // Ngày kết thúc
        'is_active',            // Trạng thái kích hoạt
    ];

    /**
     * Tự động ép kiểu dữ liệu khi truy xuất từ DB
     */
    protected $casts = [
        'start_date'          => 'datetime',
        'end_date'            => 'datetime',
        'is_active'           => 'boolean',
        'discount_value'      => 'double',
        'min_order_value'     => 'double',
        'max_discount_amount' => 'double',
        'usage_limit'         => 'integer',
        'usage_count'         => 'integer',
        'user_limit'          => 'integer',
    ];


    /**
     * Scope: Chỉ lấy các voucher đang kích hoạt và còn hạn
     */
    public function scopeActive($query)
    {
        $now = Carbon::now();
        return $query->where('is_active', true)
            ->where(function ($q) use ($now) {
                $q->whereNull('start_date')->orWhere('start_date', '<=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('end_date')->orWhere('end_date', '>=', $now);
            });
    }
    public function scopeExpired($query)
    {
        return $query->where('end_date', '<', now());
    }

    // Scope Inactive
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    /**
     * Kiểm tra Voucher có khả dụng không
     * @param float $orderTotal Tổng tiền đơn hàng
     * @return bool|string True nếu OK, String lỗi nếu không được
     */
    public function checkValid($orderTotal)
    {
        $now = Carbon::now();

        // 1. Check Active
        if (!$this->is_active) {
            return 'Mã giảm giá này hiện đang bị khóa.';
        }

        // 2. Check Thời gian
        if ($this->start_date && $now->lt($this->start_date)) {
            return 'Mã giảm giá chưa đến thời gian hiệu lực.';
        }
        if ($this->end_date && $now->gt($this->end_date)) {
            return 'Mã giảm giá đã hết hạn sử dụng.';
        }

        // 3. Check Số lượng tổng (Nếu có giới hạn)
        if ($this->isOutOfLimit()) {
            return 'Mã giảm giá đã hết lượt sử dụng.';
        }

        // 4. Check Giá trị đơn hàng tối thiểu
        if ($orderTotal < $this->min_order_value) {
            return 'Đơn hàng cần tối thiểu ' . NumberHelper::formatCurrency($this->min_order_value) . ' để sử dụng mã này.';
        }


        return true;
    }



    /**
     * Tính toán số tiền được giảm
     */
    public function calculateDiscountAmount($orderTotal)
    {
        $discount = 0;

        if ($this->discount_type === self::TYPE_FIXED) {
            $discount = $this->discount_value;
        } elseif ($this->discount_type === self::TYPE_PERCENT) {
            $discount = ($orderTotal * $this->discount_value) / 100;

            // Áp dụng mức giảm tối đa (Trần)
            if ($this->max_discount_amount > 0 && $discount > $this->max_discount_amount) {
                $discount = $this->max_discount_amount;
            }
        }

        // Không bao giờ giảm quá giá trị đơn hàng (Tránh âm tiền)
        return min($discount, $orderTotal);
    }

    public function isOutOfLimit()
    {
        return $this->usage_limit > 0 && $this->usage_count >= $this->usage_limit;
    }
}
