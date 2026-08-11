<?php

namespace App\Enums;

enum StudentProcessingStage: string
{
    case Input = 'input';
    case School = 'school';
    case Embassy = 'embassy';
    case Coe = 'coe';
    case Fail = 'fail';
    case OnHold = 'on_hold';
    case Visa = 'visa';
    case Departed = 'departed';
    case Withdrawn = 'withdrawn';

    public function label(): string
    {
        return match ($this) {
            self::Input     => 'Tiếp nhận',
            self::School    => 'Xử lý & Gửi trường',
            self::Embassy   => 'Trình Cục/ĐSQ',
            self::Coe       => 'Đã có COE',
            self::Fail      => 'Trượt COE/CODE/VISA',
            self::OnHold    => 'Bảo lưu',
            self::Visa      => 'Đã có Visa/Vé',
            self::Departed  => 'Xuất cảnh',
            self::Withdrawn => 'Phát sinh / Đã rút hồ sơ',
        };
    }

    public function topBorderClass(): string
    {
        return match ($this) {
            self::Input     => 'border-top-slate',
            self::School    => 'border-top-blue',
            self::Embassy   => 'border-top-purple',
            self::Coe       => 'border-top-cyan',
            self::Fail      => 'border-top-orange',
            self::OnHold    => 'border-top-yellow',
            self::Visa      => 'border-top-green',
            self::Departed  => 'border-top-teal',
            self::Withdrawn => 'border-top-red',
        };
    }

    public static function options(): array
    {
        return array_map(
            fn(self $case) => ['value' => $case->value, 'label' => $case->label(), 'borderClass' => $case->topBorderClass()],
            self::cases()
        );
    }
}
