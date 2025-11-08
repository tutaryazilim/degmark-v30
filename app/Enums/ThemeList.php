<?php

namespace App\Enums;

enum ThemeList: string {
case MAIN = 'one';
case TWO = 'two';
case THREE = 'three';

    public static function themes(): object {
        return (object) [
            (object) [
                'name'       => self::MAIN->value,
                'title'      => __('Home One'),
                'screenshot' => 'backend/img/theme_one.webp',
            ],
            (object) [
                'name'       => self::TWO->value,
                'title'      => __('Home Two'),
                'screenshot' => 'backend/img/theme_two.webp',
            ],
            (object) [
                'name'       => self::THREE->value,
                'title'      => __('Home Three'),
                'screenshot' => 'backend/img/theme_three.webp',
            ],
        ];
    }
}
