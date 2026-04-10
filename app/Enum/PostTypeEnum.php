<?php

namespace App\Enum;

enum PostTypeEnum: string
{
    case Post = 'post';
    case Page = 'page';

    public static function labels(): array
    {
        return [
            self::Post->value => 'Post / Artikel',
            self::Page->value => 'Halaman Statis',
        ];
    }

    public function label(): string
    {
        return match($this) {
            self::Post => 'Post / Artikel',
            self::Page => 'Halaman Statis',
        };
    }
}
