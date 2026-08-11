<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IdCardConfig extends Model
{
    use HasFactory;

    protected $fillable = [
        'market',
        'company_name',
        'company_address',
        'company_hotline',
        'logo_url',
        'bg_color',
        'show_foreign_name',
        'show_birth_place',
        'show_birth_year',
        'show_student_code',
        'label_birth_place',
        'label_birth_year',
        'label_student_code',
    ];

    protected $casts = [
        'show_foreign_name' => 'boolean',
        'show_birth_place' => 'boolean',
        'show_birth_year' => 'boolean',
        'show_student_code' => 'boolean',
    ];

    public static function getForMarket(?string $market)
    {
        if (empty($market) || $market === 'Khác') {
            return self::whereNull('market')->orWhere('market', '')->first() ?: new self(self::defaultConfig());
        }

        $config = self::where('market', $market)->first();
        if (!$config) {
            $config = self::whereNull('market')->orWhere('market', '')->first() ?: new self(self::defaultConfig());
        }

        return $config;
    }

    public static function defaultConfig()
    {
        return [
            'company_name' => 'CÔNG TY CP HTQT KBTECH',
            'company_address' => '34 Võ Thúc Đồng - Bến Thủy - Vinh',
            'company_hotline' => '1900 98 98 85',
            'logo_url' => '',
            'bg_color' => '#0084c8',
            'show_foreign_name' => true,
            'show_birth_place' => true,
            'show_birth_year' => true,
            'show_student_code' => true,
            'label_birth_place' => '出身地:',
            'label_birth_year' => '年生:',
            'label_student_code' => 'コード:',
        ];
    }
}
