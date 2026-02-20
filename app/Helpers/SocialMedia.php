<?php

namespace App\Helpers;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class SocialMedia
{
    public static function socials(): Collection
    {
        $data = [
            [
                'id' => 'facebook',
                'name' => 'Facebook',
                'icon' => 'fa-brands fa-facebook',
                'color' => '#1877F2', // Xanh Facebook chuẩn
                'value' => '',
                'placeholder' => 'https://facebook.com/username',
            ],
            [
                'id' => 'youtube',
                'name' => 'YouTube',
                'icon' => 'fa-brands fa-youtube',
                'color' => '#FF0000', // Đỏ YouTube
                'value' => '',
                'placeholder' => 'https://youtube.com/@channel',
            ],
            [
                'id' => 'linkedin',
                'name' => 'LinkedIn',
                'icon' => 'fa-brands fa-linkedin',
                'color' => '#0A66C2', // Xanh LinkedIn
                'value' => '',
                'placeholder' => 'https://linkedin.com/in/username',
            ],
            [
                'id' => 'instagram',
                'name' => 'Instagram',
                'icon' => 'fa-brands fa-instagram',
                'color' => '#E1306C', // Màu hồng đặc trưng
                'value' => '',
                'placeholder' => 'https://instagram.com/username',
            ],
            [
                'id' => 'twitter',
                'name' => 'X (Twitter)',
                'icon' => 'fa-brands fa-x-twitter',
                'color' => '#000000', // Đen
                'value' => '',
                'placeholder' => 'https://x.com/username',
            ],
            [
                'id' => 'tiktok',
                'name' => 'TikTok',
                'icon' => 'fa-brands fa-tiktok',
                'color' => '#000000',
                'value' => '',
                'placeholder' => 'https://tiktok.com/@username',
            ],
            [
                'id' => 'website',
                'name' => 'Website / Portfolio',
                'icon' => 'fa-solid fa-globe',
                'color' => '#4B5563', // Gray-600
                'value' => '',
                'placeholder' => 'https://your-website.com',
            ],
        ];

        return collect($data)->map(function ($item) {
            return (object) $item;
        });
    }

    public static function get(string $id): ?object
    {
        return self::socials()->firstWhere('id', Str::lower($id));
    }
}
