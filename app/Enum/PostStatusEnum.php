<?php

namespace App\Enum;

enum PostStatusEnum: string
{
    case Draft     = 'draft';
    case Published = 'published';
    case Scheduled = 'scheduled';
    case Archived  = 'archived';

    public static function labels(): array
    {
        return [
            self::Draft->value     => 'Draft',
            self::Published->value => 'Published',
            self::Scheduled->value => 'Scheduled',
            self::Archived->value  => 'Archived',
        ];
    }

    public function label(): string
    {
        return match($this) {
            self::Draft     => 'Draft',
            self::Published => 'Published',
            self::Scheduled => 'Scheduled',
            self::Archived  => 'Archived',
        };
    }

    public function badgeClass(): string
    {
        return match($this) {
            self::Draft     => 'badge-gray',
            self::Published => 'badge-green',
            self::Scheduled => 'badge-blue',
            self::Archived  => 'badge-red',
        };
    }
}
