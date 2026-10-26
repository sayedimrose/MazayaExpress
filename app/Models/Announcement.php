<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $connection = 'mysql';

    protected $table = 'announcements';

    public const DISPLAY_ONCE = 'once';
    public const DISPLAY_EVERY_TIME = 'every_time';

    public const DISPLAY_MODES = [
        self::DISPLAY_ONCE => 'Show once (skip after seen)',
        self::DISPLAY_EVERY_TIME => 'Show every time',
    ];

    public const STATUSES = ['active', 'inactive'];

    public const TYPE_AD = 'ad';
    public const TYPE_POST = 'post';

    public const TYPES = [
        self::TYPE_AD => 'Ad (image banner)',
        self::TYPE_POST => 'Post (card)',
    ];

    public static function displayModes(): array
    {
        return self::DISPLAY_MODES;
    }

    public static function types(): array
    {
        return self::TYPES;
    }

    protected $fillable = [
        'type',
        'title_en',
        'title_ar',
        'body_en',
        'body_ar',
        'image',
        'action_label_en',
        'action_label_ar',
        'action_url',
        'display_mode',
        'status',
        'starts_at',
        'ends_at',
        'sort_order',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'sort_order' => 'integer',
    ];
}
