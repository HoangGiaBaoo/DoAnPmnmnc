<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pending = 'pending';
    case Shipping = 'shipping';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Chờ xác nhận',
            self::Shipping => 'Đang giao',
            self::Completed => 'Hoàn thành',
            self::Cancelled => 'Đã hủy',
        };
    }

    /** Màu badge Bootstrap ở trang quản trị. */
    public function color(): string
    {
        return match ($this) {
            self::Pending => 'warning',
            self::Shipping => 'primary',
            self::Completed => 'success',
            self::Cancelled => 'danger',
        };
    }

    /** Biểu tượng Font Awesome. */
    public function icon(): string
    {
        return match ($this) {
            self::Pending => 'fa-clock',
            self::Shipping => 'fa-truck',
            self::Completed => 'fa-check-circle',
            self::Cancelled => 'fa-times-circle',
        };
    }

    /**
     * Các trạng thái được chuyển tới. Đơn hoàn thành hoặc đã hủy là kết thúc,
     * không quay lại được (đồ án cũ cho nhảy tùy ý nên tồn kho và doanh thu sai).
     *
     * @return list<self>
     */
    public function nextStatuses(): array
    {
        return match ($this) {
            self::Pending => [self::Shipping, self::Cancelled],
            self::Shipping => [self::Completed, self::Cancelled],
            self::Completed, self::Cancelled => [],
        };
    }

    public function canChangeTo(self $status): bool
    {
        return in_array($status, $this->nextStatuses(), true);
    }
}
